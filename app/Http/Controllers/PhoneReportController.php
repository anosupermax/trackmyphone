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
        } catch (RuntimeException $exception) {
            report($exception);

            throw ValidationException::withMessages([
                'state' => 'Tracking is not available in the selected state right now. Please choose another state.',
            ]);
        }

        $report = PhoneReport::create([
            'user_id' => $request->user()?->id,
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

        return redirect()->route('reports.payment.show', ['token' => $report->access_token])
            ->with('status', 'Your details have been saved. Pay ₦25,000 to continue tracking.');
    }

    public function payment(string $token): View|RedirectResponse
    {
        $report = $this->findByAccessToken($token);

        if ($report->isPaid()) {
            return $this->redirectToTracking($report);
        }

        return view('reports.payment', [
            'report' => $report,
            'fee' => PhoneReport::TRACKING_FEE,
        ]);
    }

    public function pay(Request $request, string $token, PaystackService $paystack): RedirectResponse
    {
        $report = $this->findByAccessToken($token);

        if ($report->isPaid()) {
            return $this->redirectToTracking($report)
                ->with('status', 'Payment has already been confirmed.');
        }

        $reference = 'TMP-'.$report->id.'-'.Str::lower(Str::random(16));

        try {
            $authorizationUrl = $paystack->initialize(
                $report,
                $reference,
                route('reports.payment.callback', ['token' => $report->access_token]),
            );
        } catch (RuntimeException $exception) {
            report($exception);

            $this->notifier->paymentFailed($report, 'Could not start payment: '.$exception->getMessage(), $reference);

            return redirect()->route('reports.payment.show', ['token' => $report->access_token])
                ->with('error', 'Unable to start the payment right now. Please try again.');
        }

        $report->forceFill(['payment_reference' => $reference])->save();

        return redirect()->away($authorizationUrl);
    }

    public function paymentCallback(Request $request, string $token, PaystackService $paystack): RedirectResponse
    {
        $report = $this->findByAccessToken($token);

        if ($report->isPaid()) {
            return $this->redirectToTracking($report)
                ->with('status', 'Payment has already been confirmed.');
        }

        $reference = $request->query('reference', $request->query('trxref'));

        if (! is_string($reference) || $reference === '' || $report->payment_reference === null || ! hash_equals($report->payment_reference, $reference)) {
            $this->notifier->paymentFailed($report, 'Payment reference is missing or does not match this report.', is_string($reference) ? $reference : null);

            return redirect()->route('reports.payment.show', ['token' => $report->access_token])
                ->with('error', 'Payment reference is missing or does not match this report.');
        }

        try {
            $paystack->verify($reference, $report);
        } catch (RuntimeException $exception) {
            report($exception);

            $this->notifier->paymentFailed($report, 'Payment verification failed: '.$exception->getMessage(), $reference);

            return redirect()->route('reports.payment.show', ['token' => $report->access_token])
                ->with('error', 'Payment could not be confirmed. Please try again.');
        }

        try {
            DB::transaction(function () use ($report) {
                $report->forceFill([
                    'paid_at' => now(),
                    'simulation_status' => PhoneReport::STATUS_ACTIVE,
                    'tracking_id' => $report->tracking_id ?: PhoneReport::generateTrackingId(),
                ])->save();

                $this->tracking->start($report);
            });
        } catch (RuntimeException $exception) {
            report($exception);

            $this->notifier->paymentFailed($report, 'Payment was received but tracking could not start: '.$exception->getMessage(), $reference);

            return redirect()->route('reports.payment.show', ['token' => $report->access_token])
                ->with('error', 'Payment was received, but tracking could not start right now. Please try again.');
        }

        $report->refresh();

        $this->notifier->paymentSuccessful($report, $reference);

        return redirect()->route('track.show', $report->tracking_id)
            ->with('status', 'Payment confirmed. Your tracking ID is '.$report->tracking_id.'. Save it to check your phone location anytime.');
    }

    public function show(string $trackingId): View
    {
        $report = $this->findByTrackingId($trackingId);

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

    public function trackingData(string $trackingId): JsonResponse
    {
        $report = $this->findByTrackingId($trackingId);

        return response()->json([
            'report_id' => $report->id,
            'tracking_id' => $report->tracking_id,
            'simulation_status' => $report->simulation_status,
            'last_simulated_at' => $report->last_simulated_at?->toIso8601String(),
            'next_update_at' => $report->next_update_at?->toIso8601String(),
            'last_history_id' => $report->locationHistory()->max('id'),
        ]);
    }

    public function complete(Request $request, string $trackingId): RedirectResponse
    {
        $report = $this->findByTrackingId($trackingId);

        if ($report->simulation_status === PhoneReport::STATUS_COMPLETED) {
            return redirect()->route('track.show', $report->tracking_id)
                ->with('status', 'This report is already marked as recovered.');
        }

        $report->forceFill([
            'simulation_status' => PhoneReport::STATUS_COMPLETED,
            'completed_at' => now(),
            'next_update_at' => null,
        ])->save();

        return redirect()->route('track.show', $report->tracking_id)
            ->with('status', 'Report marked as recovered. Tracking has been completed.');
    }

    private function findByAccessToken(string $token): PhoneReport
    {
        return PhoneReport::query()
            ->where('access_token', $token)
            ->firstOrFail();
    }

    private function findByTrackingId(string $trackingId): PhoneReport
    {
        return PhoneReport::query()
            ->where('tracking_id', strtoupper(trim($trackingId)))
            ->firstOrFail();
    }

    private function redirectToTracking(PhoneReport $report): RedirectResponse
    {
        if ($report->tracking_id === null) {
            $report->forceFill(['tracking_id' => PhoneReport::generateTrackingId()])->save();
        }

        return redirect()->route('track.show', $report->tracking_id);
    }
}
