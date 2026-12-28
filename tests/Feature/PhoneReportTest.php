<?php

namespace Tests\Feature;

use App\Mail\TrackingIdMail;
use App\Models\DemoLocation;
use App\Models\PhoneReport;
use Database\Seeders\DemoLocationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\CreatesPhoneReports;
use Tests\TestCase;

class PhoneReportTest extends TestCase
{
    use CreatesPhoneReports, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DemoLocationSeeder::class);
    }

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'customer_email' => 'buyer@example.com',
            'phone_number' => '08031234567',
            'imei' => '356789012345678',
            'demo_reference' => 'DEMO-POLICE-LAG-001',
        ], $overrides);
    }

    private function makeUnpaidReport(array $overrides = []): PhoneReport
    {
        return PhoneReport::create(array_merge([
            'customer_email' => 'buyer@example.com',
            'phone_number' => '08031234567',
            'phone_brand' => 'Samsung',
            'phone_model' => 'Galaxy S24 Ultra',
            'state' => 'Lagos',
            'city' => 'Ikeja',
            'stolen_at' => now()->subDay()->toDateString(),
            'simulation_status' => PhoneReport::STATUS_PAUSED,
        ], $overrides));
    }

    public function test_report_create_page_renders_for_guests(): void
    {
        $this->get('/reports/create')
            ->assertOk()
            ->assertSee('Start Tracking')
            ->assertSee('Continue')
            ->assertDontSee('Fill the form, pay ₦5,000, then receive your tracking ID')
            ->assertSee('Email Address')
            ->assertSee('We will email your tracking ID to this address once payment is confirmed.')
            ->assertDontSee('Theft details')
            ->assertDontSee('State Where the Phone Was Stolen')
            ->assertDontSee('City or Local Government Area')
            ->assertDontSee('Date the Phone Was Stolen')
            ->assertDontSee('Additional Description');
    }

    public function test_report_create_page_offers_phone_number_or_imei_tracking(): void
    {
        $this->get('/reports/create')
            ->assertOk()
            ->assertSee('Track Using')
            ->assertSee('Phone number')
            ->assertSee('IMEI');
    }

    public function test_phone_number_report_can_be_submitted_without_brand_model_or_theft_details(): void
    {
        $response = $this->post('/reports', $this->validPayload([
            'customer_email' => ' Buyer@Example.COM ',
        ]));

        $report = PhoneReport::firstOrFail();

        $response->assertRedirect(route('reports.payment.show', ['token' => $report->access_token]));

        $this->assertSame('buyer@example.com', $report->customer_email);
        $this->assertSame('buyer@example.com', $report->notificationEmail());
        $this->assertSame(PhoneReport::METHOD_PHONE_NUMBER, $report->tracking_method);
        $this->assertNull($report->phone_brand);
        $this->assertNull($report->phone_model);
        $this->assertNull($report->description);
        $this->assertSame(now()->toDateString(), $report->stolen_at->toDateString());
        $this->assertNotNull($report->state);
        $this->assertNotNull($report->city);
        $this->assertTrue(DemoLocation::query()
            ->where('state', $report->state)
            ->where('city', $report->city)
            ->where('is_active', true)
            ->exists());
    }

    public function test_imei_tracking_requires_a_brand_and_model(): void
    {
        $this->post('/reports', $this->validPayload([
            'tracking_method' => PhoneReport::METHOD_IMEI,
            'phone_number' => '',
        ]))->assertSessionHasErrors(['phone_brand', 'phone_model']);

        $this->assertDatabaseCount('phone_reports', 0);
    }

    public function test_report_can_be_submitted_for_tracking_by_imei_without_a_phone_number(): void
    {
        $response = $this->post('/reports', $this->validPayload([
            'tracking_method' => PhoneReport::METHOD_IMEI,
            'phone_number' => '',
            'phone_brand' => 'Samsung',
            'phone_model' => 'Galaxy S24 Ultra',
        ]));

        $report = PhoneReport::firstOrFail();

        $response->assertRedirect(route('reports.payment.show', ['token' => $report->access_token]));

        $this->assertSame(PhoneReport::METHOD_IMEI, $report->tracking_method);
        $this->assertNull($report->phone_number);
        $this->assertSame('356789012345678', $report->imei);
        $this->assertSame('3567*********78', $report->masked_identifier);
        $this->assertNull($report->user_id);
        $this->assertNotNull($report->access_token);
        $this->assertNull($report->tracking_id);
    }

    public function test_imei_tracking_requires_an_imei_number(): void
    {
        $this->post('/reports', $this->validPayload([
            'tracking_method' => PhoneReport::METHOD_IMEI,
            'imei' => '',
        ]))->assertSessionHasErrors('imei');

        $this->assertDatabaseCount('phone_reports', 0);
    }

    public function test_phone_number_tracking_requires_a_phone_number(): void
    {
        $this->post('/reports', $this->validPayload([
            'tracking_method' => PhoneReport::METHOD_PHONE_NUMBER,
            'phone_number' => '',
        ]))->assertSessionHasErrors('phone_number');

        $this->assertDatabaseCount('phone_reports', 0);
    }

    public function test_submitting_a_report_redirects_guest_to_payment_without_starting_tracking(): void
    {
        $response = $this->post('/reports', $this->validPayload());

        $report = PhoneReport::firstOrFail();

        $response->assertRedirect(route('reports.payment.show', ['token' => $report->access_token]));

        $this->assertNull($report->user_id);
        $this->assertNotNull($report->access_token);
        $this->assertNull($report->tracking_id);
        $this->assertSame(PhoneReport::STATUS_PAUSED, $report->simulation_status);
        $this->assertNull($report->paid_at);
        $this->assertNull($report->current_latitude);
        $this->assertNull($report->current_longitude);
        $this->assertNull($report->next_update_at);
        $this->assertDatabaseCount('location_history', 0);
    }

    public function test_payment_page_asks_for_the_tracking_fee(): void
    {
        $report = $this->makeUnpaidReport();

        $this->get(route('reports.payment.show', ['token' => $report->access_token]))
            ->assertOk()
            ->assertSee('Pay ₦5,000 to continue tracking')
            ->assertSee('Paystack')
            ->assertSee('Phone number')
            ->assertSee('08031234567')
            ->assertSee('buyer@example.com')
            ->assertSee('tracking ID will be generated after payment is confirmed');
    }

    public function test_pay_redirects_to_paystack_checkout(): void
    {
        config(['services.paystack.secret' => 'sk_test_fake', 'services.paystack.base_url' => 'https://api.paystack.co']);

        Http::preventStrayRequests();
        Http::fake([
            'https://api.paystack.co/transaction/initialize' => Http::response([
                'status' => true,
                'message' => 'Authorization URL created',
                'data' => [
                    'authorization_url' => 'https://checkout.paystack.com/test-auth',
                    'access_code' => 'test-access',
                    'reference' => 'ignored-by-app',
                ],
            ]),
        ]);

        $report = $this->makeUnpaidReport();

        $response = $this->post(route('reports.payment.pay', ['token' => $report->access_token]));

        $response->assertRedirect('https://checkout.paystack.com/test-auth');

        $report->refresh();

        $this->assertNotNull($report->payment_reference);
        $this->assertNull($report->paid_at);
        $this->assertSame(PhoneReport::STATUS_PAUSED, $report->simulation_status);
        $this->assertDatabaseCount('location_history', 0);

        Http::assertSent(function ($request) use ($report) {
            return $request->url() === 'https://api.paystack.co/transaction/initialize'
                && $request->method() === 'POST'
                && $request->hasHeader('Authorization', 'Bearer sk_test_fake')
                && $request['email'] === 'buyer@example.com'
                && (int) $request['amount'] === PhoneReport::TRACKING_FEE * 100
                && $request['reference'] === $report->payment_reference
                && $request['callback_url'] === route('reports.payment.callback', ['token' => $report->access_token])
                && (int) $request['metadata']['report_id'] === $report->id;
        });
    }

    public function test_paystack_callback_verifies_payment_generates_a_tracking_id_and_starts_tracking(): void
    {
        Mail::fake();
        config(['services.paystack.secret' => 'sk_test_fake', 'services.paystack.base_url' => 'https://api.paystack.co']);

        $report = $this->makeUnpaidReport(['payment_reference' => 'TMP-guest-testref']);

        Http::preventStrayRequests();
        Http::fake([
            'https://api.paystack.co/transaction/verify/TMP-guest-testref' => Http::response([
                'status' => true,
                'message' => 'Verification successful',
                'data' => [
                    'status' => 'success',
                    'reference' => 'TMP-guest-testref',
                    'amount' => PhoneReport::TRACKING_FEE * 100,
                    'currency' => 'NGN',
                    'metadata' => ['report_id' => $report->id],
                ],
            ]),
        ]);

        $response = $this->get(route('reports.payment.callback', [
            'token' => $report->access_token,
            'reference' => 'TMP-guest-testref',
        ]));

        $report->refresh();

        $this->assertNotNull($report->tracking_id);
        $this->assertMatchesRegularExpression('/^TMP-[A-Z0-9]{10}$/', $report->tracking_id);
        $response->assertRedirect(route('track.show', $report->tracking_id));

        $this->assertNotNull($report->paid_at);
        $this->assertSame(PhoneReport::STATUS_ACTIVE, $report->simulation_status);
        $this->assertNotNull($report->current_latitude);
        $this->assertNotNull($report->current_longitude);
        $this->assertSame('Lagos', $report->currentDemoLocation->state);
        $this->assertNotNull($report->next_update_at);

        $this->assertDatabaseHas('location_history', [
            'phone_report_id' => $report->id,
            'update_number' => 1,
            'is_initial' => true,
            'state' => 'Lagos',
        ]);

        Http::assertSent(fn ($request) => $request->url() === 'https://api.paystack.co/transaction/verify/TMP-guest-testref'
            && $request->hasHeader('Authorization', 'Bearer sk_test_fake'));

        $this->get(route('track.show', $report->tracking_id))
            ->assertOk()
            ->assertSee($report->tracking_id)
            ->assertSee('Galaxy S24 Ultra')
            ->assertSee($report->current_city)
            ->assertSee('Report details');

        Mail::assertSent(TrackingIdMail::class, function (TrackingIdMail $mail) use ($report) {
            return $mail->hasTo('buyer@example.com')
                && $mail->report->is($report)
                && str_contains($mail->render(), $report->tracking_id);
        });
    }

    public function test_failed_paystack_verification_keeps_the_report_unpaid(): void
    {
        Mail::fake();
        config(['services.paystack.secret' => 'sk_test_fake', 'services.paystack.base_url' => 'https://api.paystack.co']);

        $report = $this->makeUnpaidReport(['payment_reference' => 'TMP-guest-fail-ref']);

        Http::preventStrayRequests();
        Http::fake([
            'https://api.paystack.co/transaction/verify/TMP-guest-fail-ref' => Http::response([
                'status' => true,
                'message' => 'Verification successful',
                'data' => [
                    'status' => 'failed',
                    'reference' => 'TMP-guest-fail-ref',
                    'amount' => PhoneReport::TRACKING_FEE * 100,
                    'currency' => 'NGN',
                ],
            ]),
        ]);

        $this->get(route('reports.payment.callback', [
            'token' => $report->access_token,
            'reference' => 'TMP-guest-fail-ref',
        ]))->assertRedirect(route('reports.payment.show', ['token' => $report->access_token]));

        $report->refresh();

        $this->assertNull($report->paid_at);
        $this->assertNull($report->tracking_id);
        $this->assertSame(PhoneReport::STATUS_PAUSED, $report->simulation_status);
        $this->assertDatabaseCount('location_history', 0);
        Mail::assertNotSent(TrackingIdMail::class);
    }

    public function test_callback_rejects_a_reference_that_does_not_match_the_report(): void
    {
        config(['services.paystack.secret' => 'sk_test_fake', 'services.paystack.base_url' => 'https://api.paystack.co']);

        Http::fake();

        $report = $this->makeUnpaidReport(['payment_reference' => 'TMP-expected-ref']);

        $this->get(route('reports.payment.callback', [
            'token' => $report->access_token,
            'reference' => 'TMP-other-ref',
        ]))->assertRedirect(route('reports.payment.show', ['token' => $report->access_token]));

        Http::assertNothingSent();

        $report->refresh();

        $this->assertNull($report->paid_at);
        $this->assertNull($report->tracking_id);
        $this->assertSame(PhoneReport::STATUS_PAUSED, $report->simulation_status);
        $this->assertDatabaseCount('location_history', 0);
    }

    public function test_callback_rejects_a_payment_with_the_wrong_amount(): void
    {
        config(['services.paystack.secret' => 'sk_test_fake', 'services.paystack.base_url' => 'https://api.paystack.co']);

        $report = $this->makeUnpaidReport(['payment_reference' => 'TMP-low-ref']);

        Http::preventStrayRequests();
        Http::fake([
            'https://api.paystack.co/transaction/verify/TMP-low-ref' => Http::response([
                'status' => true,
                'message' => 'Verification successful',
                'data' => [
                    'status' => 'success',
                    'reference' => 'TMP-low-ref',
                    'amount' => 100,
                    'currency' => 'NGN',
                ],
            ]),
        ]);

        $this->get(route('reports.payment.callback', [
            'token' => $report->access_token,
            'reference' => 'TMP-low-ref',
        ]))->assertRedirect(route('reports.payment.show', ['token' => $report->access_token]));

        $report->refresh();

        $this->assertNull($report->paid_at);
        $this->assertNull($report->tracking_id);
        $this->assertDatabaseCount('location_history', 0);
    }

    public function test_unknown_payment_tokens_return_not_found(): void
    {
        $this->get('/reports/payment/not-a-real-token')->assertNotFound();
        $this->post('/reports/payment/not-a-real-token')->assertNotFound();
        $this->get('/reports/payment/not-a-real-token/callback?reference=x')->assertNotFound();
    }

    public function test_unknown_tracking_ids_return_not_found(): void
    {
        $this->get('/track/TMP-DOESNOTEXIST')->assertNotFound();
        $this->getJson('/track/TMP-DOESNOTEXIST/data')->assertNotFound();
        $this->patch('/track/TMP-DOESNOTEXIST/complete')->assertNotFound();
    }

    public function test_tracking_id_lookup_opens_the_tracking_page(): void
    {
        $report = $this->makeReport(null);

        $this->get('/track?tracking_id='.strtolower($report->tracking_id))
            ->assertRedirect(route('track.show', $report->tracking_id));

        $this->get(route('track.show', $report->tracking_id))
            ->assertOk()
            ->assertSee($report->tracking_id)
            ->assertSee('Samsung')
            ->assertSee('Galaxy S24 Ultra')
            ->assertSee('Report details')
            ->assertSee('Current location');
    }

    public function test_report_validation_rejects_invalid_input(): void
    {
        $this->post('/reports', $this->validPayload([
            'customer_email' => 'not-an-email',
            'phone_number' => '12345',
            'imei' => 'abc123',
            'demo_reference' => '12345678901',
        ]))->assertSessionHasErrors(['customer_email', 'phone_number', 'imei', 'demo_reference']);

        $this->assertDatabaseCount('phone_reports', 0);
    }

    public function test_customer_email_is_required(): void
    {
        $this->post('/reports', $this->validPayload([
            'customer_email' => '',
        ]))->assertSessionHasErrors('customer_email');

        $this->assertDatabaseCount('phone_reports', 0);
    }

    public function test_reports_cannot_be_submitted_when_no_active_demo_locations_exist(): void
    {
        DemoLocation::query()->update(['is_active' => false]);

        $this->post('/reports', $this->validPayload())
            ->assertSessionHasErrors('tracking_method');

        $this->assertDatabaseCount('phone_reports', 0);
    }

    public function test_tracking_data_returns_the_latest_state_by_tracking_id(): void
    {
        $report = $this->makeReport(null);

        $this->getJson(route('reports.tracking-data', $report->tracking_id))
            ->assertOk()
            ->assertJson([
                'report_id' => $report->id,
                'tracking_id' => $report->tracking_id,
                'simulation_status' => PhoneReport::STATUS_ACTIVE,
                'last_history_id' => $report->locationHistory()->max('id'),
            ]);
    }

    public function test_a_visitor_with_the_tracking_id_can_mark_a_report_as_recovered(): void
    {
        $report = $this->makeReport(null);

        $this->patch(route('reports.complete', $report->tracking_id))
            ->assertRedirect(route('track.show', $report->tracking_id));

        $report->refresh();

        $this->assertSame(PhoneReport::STATUS_COMPLETED, $report->simulation_status);
        $this->assertNotNull($report->completed_at);
        $this->assertNull($report->next_update_at);
    }

    public function test_paid_reports_cannot_reopen_the_payment_page(): void
    {
        $report = $this->makeReport(null);

        $this->get(route('reports.payment.show', ['token' => $report->access_token]))
            ->assertRedirect(route('track.show', $report->tracking_id));
    }
}
