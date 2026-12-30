<?php

namespace App\Http\Controllers;

use App\Mail\TrackingIdMail;
use App\Models\TrackingPurchase;
use App\Services\AdminNotifier;
use App\Services\PaystackService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class TrackingPurchaseController extends Controller
{
    public function __construct(
        private readonly AdminNotifier $notifier,
    ) {}

    public function store(Request $request, PaystackService $paystack): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
        ], [
            'email.required' => 'Enter the email address where we should send your tracking ID.',
            'email.email' => 'Enter a valid email address, e.g. name@example.com.',
        ]);

        $email = strtolower(trim($data['email']));

        $purchase = TrackingPurchase::create([
            'email' => $email,
        ]);

        $reference = 'TMP-ID-'.$purchase->id.'-'.Str::lower(Str::random(16));

        try {
            $authorizationUrl = $paystack->initialize(
                $purchase,
                $reference,
                route('tracking-purchases.callback', ['token' => $purchase->access_token]),
            );
        } catch (RuntimeException $exception) {
            report($exception);

            $this->notifier->paymentFailed($purchase, 'Could not start payment: '.$exception->getMessage(), $reference);

            return redirect()->route('reports.create')
                ->withInput(['email' => $email])
                ->with('error', 'Unable to start the payment right now. Please try again.');
        }

        $purchase->forceFill(['payment_reference' => $reference])->save();

        return redirect()->away($authorizationUrl);
    }

    public function callback(Request $request, string $token, PaystackService $paystack): RedirectResponse
    {
        $purchase = TrackingPurchase::query()
            ->where('access_token', $token)
            ->firstOrFail();

        if ($purchase->isPaid()) {
            if ($purchase->isUsed()) {
                $report = $purchase->phoneReport;

                if ($report !== null) {
                    return redirect()->route('track.show', $report->tracking_id)
                        ->with('status', 'Payment has already been confirmed.');
                }

                return redirect()->route('reports.create')
                    ->with('error', 'This tracking ID has already been used for a report.');
            }

            $request->session()->put('tracking_purchase_id', $purchase->id);

            return redirect()->route('reports.create')
                ->with('status', 'Payment has already been confirmed. Your tracking ID is '.$purchase->tracking_id.'.');
        }

        $reference = $request->query('reference', $request->query('trxref'));

        if (! is_string($reference) || $reference === '' || $purchase->payment_reference === null || ! hash_equals($purchase->payment_reference, $reference)) {
            $this->notifier->paymentFailed($purchase, 'Payment reference is missing or does not match this purchase.', is_string($reference) ? $reference : null);

            return redirect()->route('reports.create')
                ->withInput(['email' => $purchase->email])
                ->with('error', 'Payment reference is missing or does not match this purchase.');
        }

        try {
            $paystack->verify($reference, $purchase);
        } catch (RuntimeException $exception) {
            report($exception);

            $this->notifier->paymentFailed($purchase, 'Payment verification failed: '.$exception->getMessage(), $reference);

            return redirect()->route('reports.create')
                ->withInput(['email' => $purchase->email])
                ->with('error', 'Payment could not be confirmed. Please try again.');
        }

        $purchase->forceFill([
            'paid_at' => now(),
            'tracking_id' => $purchase->tracking_id ?: TrackingPurchase::generateTrackingId(),
        ])->save();

        $purchase->refresh();

        $this->notifier->paymentSuccessful($purchase, $reference);

        $emailed = false;

        try {
            Mail::to($purchase->email)->send(new TrackingIdMail($purchase));
            $emailed = true;
        } catch (Throwable $exception) {
            report($exception);
        }

        $request->session()->put('tracking_purchase_id', $purchase->id);

        $status = 'Payment confirmed. Your tracking ID is '.$purchase->tracking_id.'.';
        $status .= $emailed
            ? ' We sent it to '.$purchase->email.'. Complete the form below to start tracking.'
            : ' Complete the form below to start tracking.';

        return redirect()->route('reports.create')
            ->with('status', $status);
    }
}
