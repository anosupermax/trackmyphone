<?php

namespace App\Services;

use App\Mail\AdminNotificationMail;
use App\Models\PhoneReport;
use App\Models\TrackingPurchase;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Throwable;

class AdminNotifier
{
    public function registration(User $user): void
    {
        $this->send(
            subject: 'New account registered — '.$user->full_name,
            heading: 'New customer registration',
            intro: 'A new customer has just created an account on '.config('app.name').'.',
            details: [
                ['label' => 'Name', 'value' => $user->full_name],
                ['label' => 'Email', 'value' => $user->email],
                ['label' => 'Phone', 'value' => (string) ($user->phone ?: 'Not provided')],
                ['label' => 'Registered at', 'value' => $this->timestamp()],
            ],
            replyToEmail: $user->email,
            replyToName: $user->full_name,
        );
    }

    public function paymentSuccessful(TrackingPurchase $purchase, string $reference): void
    {
        $this->send(
            subject: 'Payment successful — '.$this->amount().' from '.$purchase->email,
            heading: 'Payment successful',
            intro: 'A customer has purchased a tracking ID.',
            details: [
                ['label' => 'Customer email', 'value' => $purchase->email],
                ['label' => 'Tracking ID', 'value' => $purchase->tracking_id ?? 'Pending'],
                ['label' => 'Amount', 'value' => $this->amount()],
                ['label' => 'Paid at', 'value' => $purchase->paid_at?->format('j M Y, g:i A T') ?? $this->timestamp()],
                ['label' => 'Payment reference', 'value' => $reference ?: 'Not available'],
            ],
            replyToEmail: $purchase->email,
        );
    }

    public function paymentFailed(TrackingPurchase $purchase, string $reason, ?string $reference = null): void
    {
        $this->send(
            subject: 'Payment failed — '.$purchase->email,
            heading: 'Payment failed',
            intro: 'A customer payment attempt did not go through.',
            details: [
                ['label' => 'Customer email', 'value' => $purchase->email],
                ['label' => 'Expected amount', 'value' => $this->amount()],
                ['label' => 'Reason', 'value' => $reason],
                ['label' => 'Payment reference', 'value' => $reference ?: ($purchase->payment_reference ?: 'Not available')],
                ['label' => 'Failed at', 'value' => $this->timestamp()],
            ],
            replyToEmail: $purchase->email,
        );
    }

    private function amount(): string
    {
        return '₦'.number_format(PhoneReport::TRACKING_FEE);
    }

    private function timestamp(): string
    {
        return now()->format('j M Y, g:i A T');
    }

    /**
     * @param  array<int, array{label: string, value: string}>  $details
     */
    private function send(
        string $subject,
        string $heading,
        string $intro,
        array $details,
        ?string $replyToEmail = null,
        ?string $replyToName = null,
    ): void {
        $to = (string) config('tracking.notify_email');

        if ($to === '') {
            return;
        }

        try {
            Mail::to($to)->send(new AdminNotificationMail(
                eventSubject: $subject,
                heading: $heading,
                intro: $intro,
                details: $details,
                replyToEmail: $replyToEmail,
                replyToName: $replyToName,
            ));
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
