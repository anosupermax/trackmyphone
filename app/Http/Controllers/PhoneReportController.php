<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePhoneReportRequest;
use App\Models\DemoLocation;
use App\Models\PhoneReport;
use App\Models\TrackingPurchase;
use App\Services\DemoTrackingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class PhoneReportController extends Controller
{
    public function __construct(
        private readonly DemoTrackingService $tracking,
    ) {}

    public function create(Request $request): View
    {
        return view('reports.create', [
            'brands' => config('tracking.phone_brands'),
            'purchase' => $this->sessionPurchase($request),
        ]);
    }

    public function access(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tracking_id' => ['required', 'string', 'max:32'],
        ], [
            'tracking_id.required' => 'Enter your tracking ID, or purchase one if you do not have it yet.',
        ]);

        $trackingId = strtoupper(trim($data['tracking_id']));

        $purchase = TrackingPurchase::query()
            ->where('tracking_id', $trackingId)
            ->whereNotNull('paid_at')
            ->first();

        if ($purchase !== null) {
            if ($purchase->isUsed()) {
                $report = $purchase->phoneReport;

                if ($report !== null) {
                    return redirect()->route('track.show', $report->tracking_id)
                        ->with('status', 'This tracking ID already has a report.');
                }

                throw ValidationException::withMessages([
                    'tracking_id' => 'This tracking ID has already been used for a report.',
                ]);
            }

            $request->session()->put('tracking_purchase_id', $purchase->id);

            return redirect()->route('reports.create')
                ->with('status', 'Tracking ID confirmed. Complete the form to start tracking.');
        }

        $report = PhoneReport::query()->where('tracking_id', $trackingId)->first();

        if ($report !== null) {
            return redirect()->route('track.show', $report->tracking_id)
                ->with('status', 'This tracking ID already has a report.');
        }

        throw ValidationException::withMessages([
            'tracking_id' => 'No purchased tracking ID was found for that ID. Check the ID and try again, or purchase a tracking ID.',
        ]);
    }

    public function store(StorePhoneReportRequest $request): RedirectResponse
    {
        $purchase = $this->sessionPurchase($request);

        if ($purchase === null) {
            return redirect()->route('reports.create')
                ->withInput()
                ->with('error', 'Enter your tracking ID or purchase one before submitting the form.');
        }

        $data = $request->validated();

        $location = DemoLocation::query()
            ->active()
            ->inRandomOrder()
            ->first();

        if (! $location) {
            throw ValidationException::withMessages([
                'tracking_method' => 'Tracking is not available right now. Please try again later.',
            ]);
        }

        try {
            $report = DB::transaction(function () use ($request, $data, $location, $purchase) {
                $report = PhoneReport::create([
                    'user_id' => $request->user()?->id,
                    'tracking_id' => $purchase->tracking_id,
                    'customer_email' => $purchase->email,
                    'payment_reference' => $purchase->payment_reference,
                    'paid_at' => $purchase->paid_at,
                    'tracking_method' => $data['tracking_method'],
                    'phone_number' => $data['phone_number'] ?? null,
                    'phone_brand' => $data['phone_brand'] ?? null,
                    'phone_model' => $data['phone_model'] ?? null,
                    'imei' => $data['imei'] ?? null,
                    'demo_reference' => $data['demo_reference'] ?? null,
                    'state' => $location->state,
                    'city' => $location->city,
                    'stolen_at' => now()->toDateString(),
                    'description' => null,
                    'simulation_status' => PhoneReport::STATUS_ACTIVE,
                ]);

                $this->tracking->start($report);

                $purchase->forceFill([
                    'used_at' => now(),
                    'phone_report_id' => $report->id,
                ])->save();

                return $report;
            });
        } catch (RuntimeException $exception) {
            report($exception);

            throw ValidationException::withMessages([
                'tracking_method' => 'Tracking could not be started right now. Please try again.',
            ]);
        }

        $request->session()->forget('tracking_purchase_id');

        return redirect()->route('track.show', $report->tracking_id)
            ->with('status', 'Your tracking ID is '.$report->tracking_id.'. Tracking has started.');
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

    private function sessionPurchase(Request $request): ?TrackingPurchase
    {
        $purchaseId = $request->session()->get('tracking_purchase_id');

        if ($purchaseId === null) {
            return null;
        }

        $purchase = TrackingPurchase::find($purchaseId);

        if ($purchase === null || ! $purchase->isAvailable()) {
            $request->session()->forget('tracking_purchase_id');

            return null;
        }

        return $purchase;
    }

    private function findByTrackingId(string $trackingId): PhoneReport
    {
        return PhoneReport::query()
            ->where('tracking_id', strtoupper(trim($trackingId)))
            ->firstOrFail();
    }
}
