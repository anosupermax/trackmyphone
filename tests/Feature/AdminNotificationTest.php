<?php

namespace Tests\Feature;

use App\Mail\AdminNotificationMail;
use App\Models\PhoneReport;
use Database\Seeders\DemoLocationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DemoLocationSeeder::class);
    }

    private function makeUnpaidReport(string $reference): PhoneReport
    {
        return PhoneReport::create([
            'customer_email' => 'buyer@example.com',
            'phone_number' => '08031234567',
            'phone_brand' => 'Samsung',
            'phone_model' => 'Galaxy S24 Ultra',
            'state' => 'Lagos',
            'city' => 'Ikeja',
            'stolen_at' => now()->subDay()->toDateString(),
            'simulation_status' => PhoneReport::STATUS_PAUSED,
            'payment_reference' => $reference,
        ]);
    }

    private function detailValue(AdminNotificationMail $mail, string $label): ?string
    {
        foreach ($mail->details as $detail) {
            if ($detail['label'] === $label) {
                return $detail['value'];
            }
        }

        return null;
    }

    public function test_successful_payment_notifies_admin(): void
    {
        Mail::fake();
        config(['services.paystack.secret' => 'sk_test_fake', 'services.paystack.base_url' => 'https://api.paystack.co']);

        $report = $this->makeUnpaidReport('TMP-1-success-ref');

        Http::preventStrayRequests();
        Http::fake([
            'https://api.paystack.co/transaction/verify/TMP-1-success-ref' => Http::response([
                'status' => true,
                'message' => 'Verification successful',
                'data' => [
                    'status' => 'success',
                    'reference' => 'TMP-1-success-ref',
                    'amount' => PhoneReport::TRACKING_FEE * 100,
                    'currency' => 'NGN',
                    'metadata' => ['report_id' => $report->id],
                ],
            ]),
        ]);

        $this->get(route('reports.payment.callback', [
            'token' => $report->access_token,
            'reference' => 'TMP-1-success-ref',
        ]))->assertRedirect(route('track.show', $report->refresh()->tracking_id));

        Mail::assertSent(AdminNotificationMail::class, function (AdminNotificationMail $mail) use ($report) {
            return $mail->hasTo('anosupermax@gmail.com')
                && $mail->envelope()->from->address === 'noreply@track-myphone.com'
                && str_starts_with($mail->eventSubject, 'Payment successful — ₦5,000 from Guest customer')
                && $mail->replyToEmail === 'buyer@example.com'
                && $this->detailValue($mail, 'Customer email') === 'buyer@example.com'
                && $this->detailValue($mail, 'Amount') === '₦5,000'
                && $this->detailValue($mail, 'Payment reference') === 'TMP-1-success-ref'
                && str_contains((string) $this->detailValue($mail, 'Report'), $report->report_code);
        });

        Mail::assertSentCount(2);
    }

    public function test_failed_payment_callback_notifies_admin(): void
    {
        Mail::fake();
        config(['services.paystack.secret' => 'sk_test_fake', 'services.paystack.base_url' => 'https://api.paystack.co']);

        $report = $this->makeUnpaidReport('TMP-2-failed-ref');

        Http::preventStrayRequests();
        Http::fake([
            'https://api.paystack.co/transaction/verify/TMP-2-failed-ref' => Http::response([
                'status' => true,
                'message' => 'Verification successful',
                'data' => [
                    'status' => 'failed',
                    'reference' => 'TMP-2-failed-ref',
                    'amount' => PhoneReport::TRACKING_FEE * 100,
                    'currency' => 'NGN',
                ],
            ]),
        ]);

        $this->get(route('reports.payment.callback', [
            'token' => $report->access_token,
            'reference' => 'TMP-2-failed-ref',
        ]))->assertRedirect(route('reports.payment.show', ['token' => $report->access_token]));

        Mail::assertSent(AdminNotificationMail::class, function (AdminNotificationMail $mail) {
            return $mail->hasTo('anosupermax@gmail.com')
                && $mail->envelope()->from->address === 'noreply@track-myphone.com'
                && str_starts_with($mail->eventSubject, 'Payment failed — Guest customer')
                && $this->detailValue($mail, 'Reason') === 'Payment verification failed: Payment was not successful.'
                && $this->detailValue($mail, 'Payment reference') === 'TMP-2-failed-ref';
        });

        Mail::assertSentCount(1);
    }

    public function test_payment_that_cannot_be_started_notifies_admin(): void
    {
        Mail::fake();
        config(['services.paystack.secret' => 'sk_test_fake', 'services.paystack.base_url' => 'https://api.paystack.co']);

        $report = $this->makeUnpaidReport('TMP-3-init-ref');

        Http::preventStrayRequests();
        Http::fake([
            'https://api.paystack.co/transaction/initialize' => Http::response([
                'status' => false,
                'message' => 'Invalid key',
            ], 401),
        ]);

        $this->post(route('reports.payment.pay', ['token' => $report->access_token]))
            ->assertRedirect(route('reports.payment.show', ['token' => $report->access_token]))
            ->assertSessionHas('error');

        Mail::assertSent(AdminNotificationMail::class, function (AdminNotificationMail $mail) {
            return $mail->hasTo('anosupermax@gmail.com')
                && $mail->envelope()->from->address === 'noreply@track-myphone.com'
                && str_starts_with($mail->eventSubject, 'Payment failed — Guest customer')
                && $this->detailValue($mail, 'Reason') === 'Could not start payment: Paystack could not start the payment: Invalid key';
        });

        Mail::assertSentCount(1);
    }

    public function test_paystack_connection_failure_shows_a_friendly_error_and_notifies_admin(): void
    {
        Mail::fake();
        config(['services.paystack.secret' => 'sk_test_fake', 'services.paystack.base_url' => 'https://api.paystack.co']);

        $report = $this->makeUnpaidReport('TMP-4-init-ref');

        Http::preventStrayRequests();
        Http::fake([
            'https://api.paystack.co/transaction/initialize' => function () {
                throw new ConnectionException('cURL error 28: Operation timed out');
            },
        ]);

        $this->post(route('reports.payment.pay', ['token' => $report->access_token]))
            ->assertRedirect(route('reports.payment.show', ['token' => $report->access_token]))
            ->assertSessionHas('error', 'Unable to start the payment right now. Please try again.');

        Mail::assertSent(AdminNotificationMail::class, function (AdminNotificationMail $mail) {
            return $mail->hasTo('anosupermax@gmail.com')
                && str_contains((string) $this->detailValue($mail, 'Reason'), 'Could not start payment: Could not reach Paystack:');
        });

        $this->assertSame('TMP-4-init-ref', $report->refresh()->payment_reference);
    }
}
