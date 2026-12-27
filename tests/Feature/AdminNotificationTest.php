<?php

namespace Tests\Feature;

use App\Mail\AdminNotificationMail;
use App\Models\PhoneReport;
use App\Models\User;
use Database\Seeders\DemoLocationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

    private function makeUnpaidReport(User $user, string $reference): PhoneReport
    {
        return $user->phoneReports()->create([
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

    public function test_new_registration_notifies_admin(): void
    {
        Mail::fake();

        $this->post('/register', [
            'full_name' => 'Ada Obi',
            'phone' => '08031234567',
            'email' => 'ada@example.com',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
        ])->assertRedirect(route('dashboard'));

        Mail::assertSent(AdminNotificationMail::class, function (AdminNotificationMail $mail) {
            return $mail->hasTo('anosupermax@gmail.com')
                && $mail->envelope()->from->address === 'support@track-myphone.com'
                && $mail->eventSubject === 'New account registered — Ada Obi'
                && $mail->replyToEmail === 'ada@example.com'
                && $this->detailValue($mail, 'Email') === 'ada@example.com'
                && $this->detailValue($mail, 'Phone') === '08031234567';
        });

        Mail::assertSentCount(1);
    }

    public function test_successful_payment_notifies_admin(): void
    {
        Mail::fake();
        config(['services.paystack.secret' => 'sk_test_fake', 'services.paystack.base_url' => 'https://api.paystack.co']);

        $user = User::factory()->create(['full_name' => 'Ada Obi', 'email' => 'ada@example.com']);
        $report = $this->makeUnpaidReport($user, 'TMP-1-success-ref');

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

        $this->actingAs($user)->get(route('reports.payment.callback', [
            'report' => $report,
            'reference' => 'TMP-1-success-ref',
        ]))->assertRedirect(route('reports.show', $report));

        Mail::assertSent(AdminNotificationMail::class, function (AdminNotificationMail $mail) use ($report) {
            return $mail->hasTo('anosupermax@gmail.com')
                && $mail->envelope()->from->address === 'support@track-myphone.com'
                && str_starts_with($mail->eventSubject, 'Payment successful — ₦25,000 from Ada Obi')
                && $mail->replyToEmail === 'ada@example.com'
                && $this->detailValue($mail, 'Amount') === '₦25,000'
                && $this->detailValue($mail, 'Payment reference') === 'TMP-1-success-ref'
                && str_contains((string) $this->detailValue($mail, 'Report'), $report->report_code);
        });

        Mail::assertSentCount(1);
    }

    public function test_failed_payment_callback_notifies_admin(): void
    {
        Mail::fake();
        config(['services.paystack.secret' => 'sk_test_fake', 'services.paystack.base_url' => 'https://api.paystack.co']);

        $user = User::factory()->create(['full_name' => 'Ada Obi', 'email' => 'ada@example.com']);
        $report = $this->makeUnpaidReport($user, 'TMP-2-failed-ref');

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

        $this->actingAs($user)->get(route('reports.payment.callback', [
            'report' => $report,
            'reference' => 'TMP-2-failed-ref',
        ]))->assertRedirect(route('reports.payment.show', $report));

        Mail::assertSent(AdminNotificationMail::class, function (AdminNotificationMail $mail) {
            return $mail->hasTo('anosupermax@gmail.com')
                && $mail->envelope()->from->address === 'support@track-myphone.com'
                && str_starts_with($mail->eventSubject, 'Payment failed — Ada Obi')
                && $this->detailValue($mail, 'Reason') === 'Payment verification failed: Payment was not successful.'
                && $this->detailValue($mail, 'Payment reference') === 'TMP-2-failed-ref';
        });

        Mail::assertSentCount(1);
    }

    public function test_payment_that_cannot_be_started_notifies_admin(): void
    {
        Mail::fake();
        config(['services.paystack.secret' => 'sk_test_fake', 'services.paystack.base_url' => 'https://api.paystack.co']);

        $user = User::factory()->create(['full_name' => 'Ada Obi', 'email' => 'ada@example.com']);
        $report = $this->makeUnpaidReport($user, 'TMP-3-init-ref');

        Http::preventStrayRequests();
        Http::fake([
            'https://api.paystack.co/transaction/initialize' => Http::response([
                'status' => false,
                'message' => 'Invalid key',
            ], 401),
        ]);

        $this->actingAs($user)->post(route('reports.payment.pay', $report))
            ->assertRedirect(route('reports.payment.show', $report))
            ->assertSessionHas('error');

        Mail::assertSent(AdminNotificationMail::class, function (AdminNotificationMail $mail) {
            return $mail->hasTo('anosupermax@gmail.com')
                && $mail->envelope()->from->address === 'support@track-myphone.com'
                && str_starts_with($mail->eventSubject, 'Payment failed — Ada Obi')
                && $this->detailValue($mail, 'Reason') === 'Could not start payment: Paystack could not start the payment: Invalid key';
        });

        Mail::assertSentCount(1);
    }
}
