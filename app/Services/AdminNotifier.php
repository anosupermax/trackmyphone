<?php

namespace App\Services;

use App\Mail\AdminNotificationMail;
use App\Models\PhoneReport;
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

    public function paymentSuccessful(PhoneReport $report, string $reference): void
    {
        $report->loadMissing('user');

        $this->send(
            subject: 'Payment successful — '.$this->amount().' from '.$this->customerName($report),
            heading: 'Payment successful',
            intro: 'A customer has completed payment and their tracking session is now active.',
            details: $this->reportDetails($report, $reference, [
                ['label' => 'Amount', 'value' => $this->amount()],
                ['label' => 'Paid at', 'value' => $report->paid_at?->format('j M Y, g:i A T') ?? $this->timestamp()],
            ]),
            replyToEmail: $report->notificationEmail(),
            replyToName: $report->user?->full_name,
        );
    }

    public function paymentFailed(PhoneReport $report, string $reason, ?string $reference = null): void
    {
        $report->loadMissing('user');

        $this->send(
            subject: 'Payment failed — '.$this->customerName($report),
            heading: 'Payment failed',
            intro: 'A customer payment attempt did not go through.',
            details: $this->reportDetails($report, $reference ?? $report->payment_reference, [
                ['label' => 'Expected amount', 'value' => $this->amount()],
                ['label' => 'Reason', 'value' => $reason],
                ['label' => 'Failed at', 'value' => $this->timestamp()],
            ]),
            replyToEmail: $report->notificationEmail(),
            replyToName: $report->user?->full_name,
        );
    }

    /**
     * @param  array<int, array{label: string, value: string}>  $extra
     * @return array<int, array{label: string, value: string}>
     */
    private function reportDetails(PhoneReport $report, ?string $reference, array $extra): array
    {
        $user = $report->user;

        return array_merge([
            ['label' => 'Customer', 'value' => $this->customerName($report)],
            ['label' => 'Customer email', 'value' => $report->notificationEmail() ?? 'Guest checkout (no account)'],
            ['label' => 'Customer phone', 'value' => (string) ($user?->phone ?: 'Not provided')],
            ['label' => 'Report', 'value' => $report->report_code.' — '.$report->device_summary],
            ['label' => 'Location', 'value' => $report->city.', '.$report->state],
            ['label' => 'Payment reference', 'value' => $reference ?: 'Not available'],
        ], $extra);
    }

    private function customerName(PhoneReport $report): string
    {
        return $report->user?->full_name ?: 'Guest customer';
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
