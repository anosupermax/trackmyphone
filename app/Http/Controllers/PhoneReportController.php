<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePhoneReportRequest;
use App\Models\DemoLocation;
use App\Models\PhoneReport;
use App\Services\AdminNotifier;
use App\Services\DemoTrackingService;
use App\Services\PaystackService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class PhoneReportController extends Controller
{
    public function __construct(
        private readonly DemoTrackingService $tracking,
        private readonly AdminNotifier $notifier,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $allowedStatuses = [PhoneReport::STATUS_ACTIVE, PhoneReport::STATUS_PAUSED, PhoneReport::STATUS_COMPLETED];
        $status = (string) $request->input('status');
        $activeFilter = in_array($status, $allowedStatuses, true) ? $status : null;

        $reports = $user->phoneReports()
            ->when($activeFilter !== null, fn ($query) => $query->where('simulation_status', $activeFilter))
            ->latest()
            ->paginate(8)
            ->withQueryString();

        $counts = [
            'all' => $user->phoneReports()->count(),
            'active' => $user->phoneReports()->where('simulation_status', PhoneReport::STATUS_ACTIVE)->count(),
            'paused' => $user->phoneReports()->where('simulation_status', PhoneReport::STATUS_PAUSED)->count(),
            'completed' => $user->phoneReports()->where('simulation_status', PhoneReport::STATUS_COMPLETED)->count(),
        ];

        return view('reports.index', [
            'reports' => $reports,
            'counts' => $counts,
            'status' => $activeFilter,
        ]);
    }

    public function create(): View
    {
        $locationsByState = DemoLocation::query()
            ->active()
            ->orderBy('city')
            ->get(['state', 'city'])
            ->groupBy('state')
            ->map(fn ($items) => $items->pluck('city')->values());

        return view('reports.create', [
            'states' => config('nigeria.states'),
            'brands' => config('tracking.phone_brands'),
            'locationsByState' => $locationsByState,
        ]);
    }

    public function store(StorePhoneReportRequest $request): RedirectResponse
    {
        $data = $request->validated();

        try {
            $this->tracking->pickLocation($data['state']);

            $report = $request->user()->phoneReports()->create([
                'tracking_method' => $data['tracking_method'],
                'phone_number' => $data['phone_number'] ?? null,
                'phone_brand' => $data['phone_brand'],
                'phone_model' => $data['phone_model'],
                'imei' => $data['imei'] ?? null,
                'demo_reference' => $data['demo_reference'] ?? null,
                'state' => $data['state'],
                'city' => $data['city'],
                'stolen_at' => $data['stolen_at'],
                'description' => $data['description'] ?? null,
                'simulation_status' => PhoneReport::STATUS_PAUSED,
            ]);
        } catch (RuntimeException $exception) {
            report($exception);

            throw ValidationException::withMessages([
                'state' => 'Tracking is not available in the selected state right now. Please choose another state.',
            ]);
        }

        return redirect()->route('reports.payment.show', $report)
            ->with('status', 'Your details have been saved. Pay ₦25,000 to continue tracking.');
    }

    public function payment(PhoneReport $report): View|RedirectResponse
    {
        Gate::authorize('view', $report);

        if ($report->isPaid()) {
            return redirect()->route('reports.show', $report);
        }

        return view('reports.payment', [
            'report' => $report,
            'fee' => PhoneReport::TRACKING_FEE,
        ]);
    }

    public function pay(Request $request, PhoneReport $report, PaystackService $paystack): RedirectResponse
    {
        Gate::authorize('view', $report);

        if ($report->isPaid()) {
            return redirect()->route('reports.show', $report)
                ->with('status', 'Payment has already been confirmed.');
        }

        $reference = 'TMP-'.$report->id.'-'.Str::lower(Str::random(16));

        try {
            $authorizationUrl = $paystack->initialize($report, $reference, route('reports.payment.callback', $report));
        } catch (RuntimeException $exception) {
            report($exception);

            $this->notifier->paymentFailed($report, 'Could not start payment: '.$exception->getMessage(), $reference);

            return redirect()->route('reports.payment.show', $report)
                ->with('error', 'Unable to start the payment right now. Please try again.');
        }

        $report->forceFill(['payment_reference' => $reference])->save();

        return redirect()->away($authorizationUrl);
    }

    public function paymentCallback(Request $request, PhoneReport $report, PaystackService $paystack): RedirectResponse
    {
        Gate::authorize('view', $report);

        if ($report->isPaid()) {
            return redirect()->route('reports.show', $report)
                ->with('status', 'Payment has already been confirmed.');
        }

        $reference = $request->query('reference', $request->query('trxref'));

        if (! is_string($reference) || $reference === '' || $report->payment_reference === null || ! hash_equals($report->payment_reference, $reference)) {
            $this->notifier->paymentFailed($report, 'Payment reference is missing or does not match this report.', is_string($reference) ? $reference : null);

            return redirect()->route('reports.payment.show', $report)
                ->with('error', 'Payment reference is missing or does not match this report.');
        }

        try {
            $paystack->verify($reference, $report);
        } catch (RuntimeException $exception) {
            report($exception);

            $this->notifier->paymentFailed($report, 'Payment verification failed: '.$exception->getMessage(), $reference);

            return redirect()->route('reports.payment.show', $report)
                ->with('error', 'Payment could not be confirmed. Please try again.');
        }

        try {
            DB::transaction(function () use ($report) {
                $report->forceFill([
                    'paid_at' => now(),
                    'simulation_status' => PhoneReport::STATUS_ACTIVE,
                ])->save();

                $this->tracking->start($report);
            });
        } catch (RuntimeException $exception) {
            report($exception);

            $this->notifier->paymentFailed($report, 'Payment was received but tracking could not start: '.$exception->getMessage(), $reference);

            return redirect()->route('reports.payment.show', $report)
                ->with('error', 'Payment was received, but tracking could not start right now. Please try again.');
        }

        $this->notifier->paymentSuccessful($report->refresh(), $reference);

        return redirect()->route('reports.show', $report)
            ->with('status', 'Payment confirmed. Your tracking session is now active.');
    }

    public function show(PhoneReport $report): View|RedirectResponse
    {
        Gate::authorize('view', $report);

        if (! $report->isPaid()) {
            return redirect()->route('reports.payment.show', $report);
        }

        $historyDescending = $report->locationHistory()
            ->reorder('update_number', 'desc')
            ->get();

        $historyAscending = $historyDescending->reverse()->values();

        return view('reports.show', [
            'report' => $report,
            'history' => $historyDescending,
            'historyAscending' => $historyAscending,
        ]);
    }

    public function trackingData(PhoneReport $report): JsonResponse
    {
        Gate::authorize('view', $report);

        if (! $report->isPaid()) {
            return response()->json([
                'message' => 'Payment is required before tracking starts.',
            ], 403);
        }

        return response()->json([
            'report_id' => $report->id,
            'simulation_status' => $report->simulation_status,
            'last_simulated_at' => $report->last_simulated_at?->toIso8601String(),
            'next_update_at' => $report->next_update_at?->toIso8601String(),
            'last_history_id' => $report->locationHistory()->max('id'),
        ]);
    }

    public function complete(Request $request, PhoneReport $report): RedirectResponse
    {
        Gate::authorize('view', $report);

        if (! $report->isPaid()) {
            return redirect()->route('reports.payment.show', $report);
        }

        if ($report->simulation_status === PhoneReport::STATUS_COMPLETED) {
            return redirect()->route('reports.show', $report)
                ->with('status', 'This report is already marked as recovered.');
        }

        $report->forceFill([
            'simulation_status' => PhoneReport::STATUS_COMPLETED,
            'completed_at' => now(),
            'next_update_at' => null,
        ])->save();

        return redirect()->route('reports.show', $report)
            ->with('status', 'Report marked as recovered. Tracking has been completed.');
    }
}
