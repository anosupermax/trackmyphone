<?php

namespace Tests\Feature;

use App\Mail\AdminNotificationMail;
use App\Models\PhoneReport;
use App\Models\TrackingPurchase;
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

    private function makeUnpaidPurchase(string $reference): TrackingPurchase
    {
        return TrackingPurchase::create([
            'email' => 'buyer@example.com',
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

    public function test_successful_purchase_payment_notifies_admin(): void
    {
        Mail::fake();
        config(['services.paystack.secret' => 'sk_test_fake', 'services.paystack.base_url' => 'https://api.paystack.co']);

        $purchase = $this->makeUnpaidPurchase('TMP-ID-1-success-ref');

        Http::preventStrayRequests();
        Http::fake([
            'https://api.paystack.co/transaction/verify/TMP-ID-1-success-ref' => Http::response([
                'status' => true,
                'message' => 'Verification successful',
                'data' => [
                    'status' => 'success',
                    'reference' => 'TMP-ID-1-success-ref',
                    'amount' => PhoneReport::TRACKING_FEE * 100,
                    'currency' => 'NGN',
                    'metadata' => ['tracking_purchase_id' => $purchase->id],
                ],
            ]),
        ]);

        $this->get(route('tracking-purchases.callback', [
            'token' => $purchase->access_token,
            'reference' => 'TMP-ID-1-success-ref',
        ]))->assertRedirect(route('reports.create'));

        $purchase->refresh();

        Mail::assertSent(AdminNotificationMail::class, function (AdminNotificationMail $mail) use ($purchase) {
            return $mail->hasTo('anosupermax@gmail.com')
                && $mail->envelope()->from->address === 'noreply@track-myphone.com'
                && str_starts_with($mail->eventSubject, 'Payment successful — ₦5,000 from buyer@example.com')
                && $mail->replyToEmail === 'buyer@example.com'
                && $this->detailValue($mail, 'Customer email') === 'buyer@example.com'
                && $this->detailValue($mail, 'Tracking ID') === $purchase->tracking_id
                && $this->detailValue($mail, 'Amount') === '₦5,000'
                && $this->detailValue($mail, 'Payment reference') === 'TMP-ID-1-success-ref';
        });

        Mail::assertSentCount(2);
    }

    public function test_failed_purchase_payment_callback_notifies_admin(): void
    {
        Mail::fake();
        config(['services.paystack.secret' => 'sk_test_fake', 'services.paystack.base_url' => 'https://api.paystack.co']);

        $purchase = $this->makeUnpaidPurchase('TMP-ID-2-failed-ref');

        Http::preventStrayRequests();
        Http::fake([
            'https://api.paystack.co/transaction/verify/TMP-ID-2-failed-ref' => Http::response([
                'status' => true,
                'message' => 'Verification successful',
                'data' => [
                    'status' => 'failed',
                    'reference' => 'TMP-ID-2-failed-ref',
                    'amount' => PhoneReport::TRACKING_FEE * 100,
                    'currency' => 'NGN',
                ],
            ]),
        ]);

        $this->get(route('tracking-purchases.callback', [
            'token' => $purchase->access_token,
            'reference' => 'TMP-ID-2-failed-ref',
        ]))->assertRedirect(route('reports.create'))
            ->assertSessionHas('error');

        Mail::assertSent(AdminNotificationMail::class, function (AdminNotificationMail $mail) {
            return $mail->hasTo('anosupermax@gmail.com')
                && $mail->envelope()->from->address === 'noreply@track-myphone.com'
                && str_starts_with($mail->eventSubject, 'Payment failed — buyer@example.com')
                && $this->detailValue($mail, 'Reason') === 'Payment verification failed: Payment was not successful.'
                && $this->detailValue($mail, 'Payment reference') === 'TMP-ID-2-failed-ref';
        });

        Mail::assertSentCount(1);
    }

    public function test_purchase_that_cannot_be_started_notifies_admin(): void
    {
        Mail::fake();
        config(['services.paystack.secret' => 'sk_test_fake', 'services.paystack.base_url' => 'https://api.paystack.co']);

        Http::preventStrayRequests();
        Http::fake([
            'https://api.paystack.co/transaction/initialize' => Http::response([
                'status' => false,
                'message' => 'Invalid key',
            ], 401),
        ]);

        $this->post(route('tracking-purchases.store'), ['email' => 'buyer@example.com'])
            ->assertRedirect(route('reports.create'))
            ->assertSessionHas('error');

        Mail::assertSent(AdminNotificationMail::class, function (AdminNotificationMail $mail) {
            return $mail->hasTo('anosupermax@gmail.com')
                && $mail->envelope()->from->address === 'noreply@track-myphone.com'
                && str_starts_with($mail->eventSubject, 'Payment failed — buyer@example.com')
                && $this->detailValue($mail, 'Reason') === 'Could not start payment: Paystack could not start the payment: Invalid key';
        });

        Mail::assertSentCount(1);

        $purchase = TrackingPurchase::firstOrFail();
        $this->assertNull($purchase->payment_reference);
        $this->assertNull($purchase->paid_at);
    }

    public function test_paystack_connection_failure_shows_a_friendly_error_and_notifies_admin(): void
    {
        Mail::fake();
        config(['services.paystack.secret' => 'sk_test_fake', 'services.paystack.base_url' => 'https://api.paystack.co']);

        Http::preventStrayRequests();
        Http::fake([
            'https://api.paystack.co/transaction/initialize' => function () {
                throw new ConnectionException('cURL error 28: Operation timed out');
            },
        ]);

        $this->post(route('tracking-purchases.store'), ['email' => 'buyer@example.com'])
            ->assertRedirect(route('reports.create'))
            ->assertSessionHas('error', 'Unable to start the payment right now. Please try again.');

        Mail::assertSent(AdminNotificationMail::class, function (AdminNotificationMail $mail) {
            return $mail->hasTo('anosupermax@gmail.com')
                && str_contains((string) $this->detailValue($mail, 'Reason'), 'Could not start payment: Could not reach Paystack:');
        });
    }
}
