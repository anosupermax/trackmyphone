<?php

namespace Tests\Feature;

use App\Mail\TrackingIdMail;
use App\Models\DemoLocation;
use App\Models\PhoneReport;
use App\Models\TrackingPurchase;
use Database\Seeders\DemoLocationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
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
            'phone_number' => '08031234567',
            'imei' => '356789012345678',
            'demo_reference' => 'DEMO-POLICE-LAG-001',
        ], $overrides);
    }

    private function makePurchase(array $overrides = []): TrackingPurchase
    {
        return TrackingPurchase::create(array_merge([
            'email' => 'buyer@example.com',
            'tracking_id' => 'TMP-'.strtoupper(Str::random(10)),
            'payment_reference' => 'TMP-ID-test-ref',
            'paid_at' => now(),
        ], $overrides));
    }

    public function test_report_create_page_renders_the_tracking_id_gate_for_guests(): void
    {
        $this->get('/reports/create')
            ->assertOk()
            ->assertSee('Start Tracking')
            ->assertSee('I have a tracking ID')
            ->assertSee('Purchase a tracking ID with Paystack')
            ->assertSee('Email Address')
            ->assertSee('Purchase Tracking ID')
            ->assertSee('Continue')
            ->assertDontSee('Track Using')
            ->assertDontSee('Phone details')
            ->assertDontSee('Theft details')
            ->assertDontSee('State Where the Phone Was Stolen')
            ->assertDontSee('City or Local Government Area')
            ->assertDontSee('Date the Phone Was Stolen')
            ->assertDontSee('Additional Description');
    }

    public function test_unused_paid_tracking_id_can_be_entered_to_open_the_form(): void
    {
        $purchase = $this->makePurchase(['tracking_id' => 'TMP-ABC123DEF9']);

        $this->post('/reports/access', ['tracking_id' => ' tmp-abc123def9 '])
            ->assertRedirect(route('reports.create'))
            ->assertSessionHas('tracking_purchase_id', $purchase->id);

        $this->get('/reports/create')
            ->assertOk()
            ->assertSee('Your tracking ID')
            ->assertSee('TMP-ABC123DEF9')
            ->assertSee('Track Using')
            ->assertSee('Phone details')
            ->assertSee('Phone number')
            ->assertSee('IMEI')
            ->assertSee('Start Tracking')
            ->assertDontSee('Purchase a tracking ID with Paystack');
    }

    public function test_entering_an_unknown_tracking_id_shows_an_error(): void
    {
        $this->from('/reports/create')
            ->post('/reports/access', ['tracking_id' => 'TMP-NOPE123456'])
            ->assertRedirect('/reports/create')
            ->assertSessionHasErrors('tracking_id');
    }

    public function test_an_unpaid_tracking_purchase_cannot_open_the_form(): void
    {
        $this->makePurchase([
            'tracking_id' => 'TMP-UNPAID0001',
            'paid_at' => null,
        ]);

        $this->post('/reports/access', ['tracking_id' => 'TMP-UNPAID0001'])
            ->assertSessionHasErrors('tracking_id');
    }

    public function test_entering_a_tracking_id_that_already_has_a_report_redirects_to_the_tracking_page(): void
    {
        $report = $this->makeReport(null);

        $this->post('/reports/access', ['tracking_id' => strtolower($report->tracking_id)])
            ->assertRedirect(route('track.show', $report->tracking_id));
    }

    public function test_entering_a_used_tracking_purchase_redirects_to_its_report(): void
    {
        $report = $this->makeReport(null);
        $purchase = $this->makePurchase([
            'tracking_id' => $report->tracking_id,
            'used_at' => now(),
            'phone_report_id' => $report->id,
        ]);

        $this->post('/reports/access', ['tracking_id' => $purchase->tracking_id])
            ->assertRedirect(route('track.show', $report->tracking_id));
    }

    public function test_report_cannot_be_submitted_without_a_verified_tracking_id(): void
    {
        $response = $this->post('/reports', $this->validPayload());

        $response->assertRedirect(route('reports.create'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('phone_reports', 0);
    }

    public function test_a_used_tracking_purchase_cannot_be_reused_for_another_report(): void
    {
        $report = $this->makeReport(null);
        $purchase = $this->makePurchase([
            'tracking_id' => $report->tracking_id,
            'used_at' => now(),
            'phone_report_id' => $report->id,
        ]);

        $this->withSession(['tracking_purchase_id' => $purchase->id])
            ->post('/reports', $this->validPayload())
            ->assertRedirect(route('reports.create'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('phone_reports', 1);
    }

    public function test_submitting_the_form_with_a_paid_tracking_id_starts_tracking_immediately(): void
    {
        $purchase = $this->makePurchase([
            'email' => 'buyer@example.com',
            'tracking_id' => 'TMP-PAID12345',
            'payment_reference' => 'TMP-ID-paid-ref',
            'paid_at' => now()->subMinutes(2),
        ]);

        $response = $this->withSession(['tracking_purchase_id' => $purchase->id])
            ->post('/reports', $this->validPayload([
                'phone_number' => ' 0803 123 4567 ',
            ]));

        $report = PhoneReport::firstOrFail();

        $response->assertRedirect(route('track.show', 'TMP-PAID12345'))
            ->assertSessionMissing('tracking_purchase_id');

        $this->assertSame('TMP-PAID12345', $report->tracking_id);
        $this->assertSame('buyer@example.com', $report->customer_email);
        $this->assertSame('buyer@example.com', $report->notificationEmail());
        $this->assertSame('TMP-ID-paid-ref', $report->payment_reference);
        $this->assertNotNull($report->paid_at);
        $this->assertSame(PhoneReport::METHOD_PHONE_NUMBER, $report->tracking_method);
        $this->assertNull($report->phone_brand);
        $this->assertNull($report->phone_model);
        $this->assertNull($report->description);
        $this->assertSame(now()->toDateString(), $report->stolen_at->toDateString());
        $this->assertNotNull($report->state);
        $this->assertNotNull($report->city);
        $this->assertSame(PhoneReport::STATUS_ACTIVE, $report->simulation_status);
        $this->assertNotNull($report->current_latitude);
        $this->assertNotNull($report->current_longitude);
        $this->assertTrue(DemoLocation::query()
            ->where('state', $report->state)
            ->where('city', $report->city)
            ->where('is_active', true)
            ->exists());
        $this->assertDatabaseHas('location_history', [
            'phone_report_id' => $report->id,
            'update_number' => 1,
            'is_initial' => true,
        ]);

        $purchase->refresh();

        $this->assertNotNull($purchase->used_at);
        $this->assertSame($report->id, $purchase->phone_report_id);

        $this->get(route('track.show', $report->tracking_id))
            ->assertOk()
            ->assertSee($report->tracking_id)
            ->assertSee('Report details');
    }

    public function test_imei_tracking_requires_a_brand_and_model(): void
    {
        $purchase = $this->makePurchase();

        $this->withSession(['tracking_purchase_id' => $purchase->id])
            ->post('/reports', $this->validPayload([
                'tracking_method' => PhoneReport::METHOD_IMEI,
                'phone_number' => '',
            ]))->assertSessionHasErrors(['phone_brand', 'phone_model']);

        $this->assertDatabaseCount('phone_reports', 0);
        $this->assertNull($purchase->refresh()->used_at);
    }

    public function test_report_can_be_submitted_for_tracking_by_imei_without_a_phone_number(): void
    {
        $purchase = $this->makePurchase();

        $response = $this->withSession(['tracking_purchase_id' => $purchase->id])
            ->post('/reports', $this->validPayload([
                'tracking_method' => PhoneReport::METHOD_IMEI,
                'phone_number' => '',
                'phone_brand' => 'Samsung',
                'phone_model' => 'Galaxy S24 Ultra',
            ]));

        $report = PhoneReport::firstOrFail();

        $response->assertRedirect(route('track.show', $purchase->tracking_id));

        $this->assertSame($purchase->tracking_id, $report->tracking_id);
        $this->assertSame(PhoneReport::METHOD_IMEI, $report->tracking_method);
        $this->assertNull($report->phone_number);
        $this->assertSame('356789012345678', $report->imei);
        $this->assertSame('3567*********78', $report->masked_identifier);
        $this->assertNull($report->user_id);
        $this->assertNotNull($report->access_token);
    }

    public function test_imei_tracking_requires_an_imei_number(): void
    {
        $purchase = $this->makePurchase();

        $this->withSession(['tracking_purchase_id' => $purchase->id])
            ->post('/reports', $this->validPayload([
                'tracking_method' => PhoneReport::METHOD_IMEI,
                'imei' => '',
            ]))->assertSessionHasErrors('imei');

        $this->assertDatabaseCount('phone_reports', 0);
    }

    public function test_phone_number_tracking_requires_a_phone_number(): void
    {
        $purchase = $this->makePurchase();

        $this->withSession(['tracking_purchase_id' => $purchase->id])
            ->post('/reports', $this->validPayload([
                'tracking_method' => PhoneReport::METHOD_PHONE_NUMBER,
                'phone_number' => '',
            ]))->assertSessionHasErrors('phone_number');

        $this->assertDatabaseCount('phone_reports', 0);
    }

    public function test_purchasing_a_tracking_id_requires_a_valid_email(): void
    {
        $this->post('/tracking-id/purchase', ['email' => 'not-an-email'])
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('tracking_purchases', 0);
    }

    public function test_purchasing_a_tracking_id_redirects_to_paystack_checkout(): void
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

        $response = $this->post('/tracking-id/purchase', ['email' => ' Buyer@Example.COM ']);

        $response->assertRedirect('https://checkout.paystack.com/test-auth');

        $purchase = TrackingPurchase::firstOrFail();

        $this->assertSame('buyer@example.com', $purchase->email);
        $this->assertNotNull($purchase->access_token);
        $this->assertNotNull($purchase->payment_reference);
        $this->assertNull($purchase->paid_at);
        $this->assertNull($purchase->tracking_id);
        $this->assertDatabaseCount('phone_reports', 0);

        Http::assertSent(function ($request) use ($purchase) {
            return $request->url() === 'https://api.paystack.co/transaction/initialize'
                && $request->method() === 'POST'
                && $request->hasHeader('Authorization', 'Bearer sk_test_fake')
                && $request['email'] === 'buyer@example.com'
                && (int) $request['amount'] === PhoneReport::TRACKING_FEE * 100
                && $request['reference'] === $purchase->payment_reference
                && $request['callback_url'] === route('tracking-purchases.callback', ['token' => $purchase->access_token])
                && (int) $request['metadata']['tracking_purchase_id'] === $purchase->id;
        });
    }

    public function test_paystack_purchase_callback_generates_a_tracking_id_emails_it_and_unlocks_the_form(): void
    {
        Mail::fake();
        config(['services.paystack.secret' => 'sk_test_fake', 'services.paystack.base_url' => 'https://api.paystack.co']);

        $purchase = TrackingPurchase::create([
            'email' => 'buyer@example.com',
            'payment_reference' => 'TMP-ID-testref',
        ]);

        Http::preventStrayRequests();
        Http::fake([
            'https://api.paystack.co/transaction/verify/TMP-ID-testref' => Http::response([
                'status' => true,
                'message' => 'Verification successful',
                'data' => [
                    'status' => 'success',
                    'reference' => 'TMP-ID-testref',
                    'amount' => PhoneReport::TRACKING_FEE * 100,
                    'currency' => 'NGN',
                    'metadata' => ['tracking_purchase_id' => $purchase->id],
                ],
            ]),
        ]);

        $response = $this->get(route('tracking-purchases.callback', [
            'token' => $purchase->access_token,
            'reference' => 'TMP-ID-testref',
        ]));

        $purchase->refresh();

        $response->assertRedirect(route('reports.create'))
            ->assertSessionHas('tracking_purchase_id', $purchase->id)
            ->assertSessionHas('status');

        $this->assertNotNull($purchase->paid_at);
        $this->assertMatchesRegularExpression('/^TMP-[A-Z0-9]{10}$/', $purchase->tracking_id);
        $this->assertNull($purchase->used_at);
        $this->assertDatabaseCount('phone_reports', 0);
        $this->assertDatabaseCount('location_history', 0);

        Http::assertSent(fn ($request) => $request->url() === 'https://api.paystack.co/transaction/verify/TMP-ID-testref'
            && $request->hasHeader('Authorization', 'Bearer sk_test_fake'));

        Mail::assertSent(TrackingIdMail::class, function (TrackingIdMail $mail) use ($purchase) {
            return $mail->hasTo('buyer@example.com')
                && $mail->purchase->is($purchase)
                && str_contains($mail->render(), $purchase->tracking_id);
        });

        $this->get(route('reports.create'))
            ->assertOk()
            ->assertSee($purchase->tracking_id)
            ->assertSee('Track Using')
            ->assertSee('buyer@example.com');
    }

    public function test_already_paid_tracking_purchase_callback_unlocks_the_form_again(): void
    {
        Mail::fake();

        $purchase = $this->makePurchase(['tracking_id' => 'TMP-ALREADYPAID']);

        Http::fake();

        $this->get(route('tracking-purchases.callback', ['token' => $purchase->access_token]))
            ->assertRedirect(route('reports.create'))
            ->assertSessionHas('tracking_purchase_id', $purchase->id);

        Http::assertNothingSent();
        Mail::assertNotSent(TrackingIdMail::class);
    }

    public function test_failed_paystack_purchase_verification_keeps_the_purchase_unpaid(): void
    {
        Mail::fake();
        config(['services.paystack.secret' => 'sk_test_fake', 'services.paystack.base_url' => 'https://api.paystack.co']);

        $purchase = TrackingPurchase::create([
            'email' => 'buyer@example.com',
            'payment_reference' => 'TMP-ID-fail-ref',
        ]);

        Http::preventStrayRequests();
        Http::fake([
            'https://api.paystack.co/transaction/verify/TMP-ID-fail-ref' => Http::response([
                'status' => true,
                'message' => 'Verification successful',
                'data' => [
                    'status' => 'failed',
                    'reference' => 'TMP-ID-fail-ref',
                    'amount' => PhoneReport::TRACKING_FEE * 100,
                    'currency' => 'NGN',
                ],
            ]),
        ]);

        $this->get(route('tracking-purchases.callback', [
            'token' => $purchase->access_token,
            'reference' => 'TMP-ID-fail-ref',
        ]))->assertRedirect(route('reports.create'))
            ->assertSessionHas('error');

        $purchase->refresh();

        $this->assertNull($purchase->paid_at);
        $this->assertNull($purchase->tracking_id);
        $this->assertNull($purchase->used_at);
        $this->assertDatabaseCount('phone_reports', 0);
        Mail::assertNotSent(TrackingIdMail::class);
    }

    public function test_purchase_callback_rejects_a_reference_that_does_not_match_the_purchase(): void
    {
        config(['services.paystack.secret' => 'sk_test_fake', 'services.paystack.base_url' => 'https://api.paystack.co']);

        Http::fake();

        $purchase = TrackingPurchase::create([
            'email' => 'buyer@example.com',
            'payment_reference' => 'TMP-ID-expected-ref',
        ]);

        $this->get(route('tracking-purchases.callback', [
            'token' => $purchase->access_token,
            'reference' => 'TMP-ID-other-ref',
        ]))->assertRedirect(route('reports.create'))
            ->assertSessionHas('error');

        Http::assertNothingSent();

        $purchase->refresh();

        $this->assertNull($purchase->paid_at);
        $this->assertNull($purchase->tracking_id);
        $this->assertDatabaseCount('phone_reports', 0);
    }

    public function test_purchase_callback_rejects_a_payment_with_the_wrong_amount(): void
    {
        config(['services.paystack.secret' => 'sk_test_fake', 'services.paystack.base_url' => 'https://api.paystack.co']);

        $purchase = TrackingPurchase::create([
            'email' => 'buyer@example.com',
            'payment_reference' => 'TMP-ID-low-ref',
        ]);

        Http::preventStrayRequests();
        Http::fake([
            'https://api.paystack.co/transaction/verify/TMP-ID-low-ref' => Http::response([
                'status' => true,
                'message' => 'Verification successful',
                'data' => [
                    'status' => 'success',
                    'reference' => 'TMP-ID-low-ref',
                    'amount' => 100,
                    'currency' => 'NGN',
                    'metadata' => ['tracking_purchase_id' => $purchase->id],
                ],
            ]),
        ]);

        $this->get(route('tracking-purchases.callback', [
            'token' => $purchase->access_token,
            'reference' => 'TMP-ID-low-ref',
        ]))->assertRedirect(route('reports.create'))
            ->assertSessionHas('error');

        $purchase->refresh();

        $this->assertNull($purchase->paid_at);
        $this->assertNull($purchase->tracking_id);
        $this->assertDatabaseCount('phone_reports', 0);
    }

    public function test_unknown_purchase_tokens_and_old_payment_routes_return_not_found(): void
    {
        $this->get('/tracking-id/purchase/not-a-real-token/callback?reference=x')->assertNotFound();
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
        $purchase = $this->makePurchase();

        $this->withSession(['tracking_purchase_id' => $purchase->id])
            ->post('/reports', $this->validPayload([
                'phone_number' => '12345',
                'imei' => 'abc123',
                'demo_reference' => '12345678901',
            ]))->assertSessionHasErrors(['phone_number', 'imei', 'demo_reference']);

        $this->assertDatabaseCount('phone_reports', 0);
        $this->assertNull($purchase->refresh()->used_at);
    }

    public function test_reports_cannot_be_submitted_when_no_active_demo_locations_exist(): void
    {
        $purchase = $this->makePurchase();

        DemoLocation::query()->update(['is_active' => false]);

        $this->withSession(['tracking_purchase_id' => $purchase->id])
            ->post('/reports', $this->validPayload())
            ->assertSessionHasErrors('tracking_method');

        $this->assertDatabaseCount('phone_reports', 0);
        $this->assertNull($purchase->refresh()->used_at);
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
}
