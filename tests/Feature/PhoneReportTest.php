<?php

namespace Tests\Feature;

use App\Models\DemoLocation;
use App\Models\PhoneReport;
use App\Models\User;
use Database\Seeders\DemoLocationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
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
            'phone_brand' => 'Samsung',
            'phone_model' => 'Galaxy S24 Ultra',
            'imei' => '356789012345678',
            'demo_reference' => 'DEMO-POLICE-LAG-001',
            'state' => 'Lagos',
            'city' => 'Ikeja',
            'stolen_at' => now()->subDay()->toDateString(),
            'description' => 'Stolen from a bus on my way home.',
        ], $overrides);
    }

    public function test_report_create_page_renders_for_authenticated_users(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/reports/create')
            ->assertOk()
            ->assertSee('Start Tracking')
            ->assertSee('Continue')
            ->assertSee('25,000')
            ->assertSee('locations-by-state');
    }

    public function test_report_create_page_offers_phone_number_or_imei_tracking(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/reports/create')
            ->assertOk()
            ->assertSee('Track Using')
            ->assertSee('Phone number')
            ->assertSee('IMEI');
    }

    public function test_report_can_be_submitted_for_tracking_by_imei_without_a_phone_number(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/reports', $this->validPayload([
            'tracking_method' => PhoneReport::METHOD_IMEI,
            'phone_number' => '',
        ]));

        $report = PhoneReport::firstOrFail();

        $response->assertRedirect(route('reports.payment.show', $report));

        $this->assertSame(PhoneReport::METHOD_IMEI, $report->tracking_method);
        $this->assertNull($report->phone_number);
        $this->assertSame('356789012345678', $report->imei);
        $this->assertSame('3567*********78', $report->masked_identifier);
    }

    public function test_imei_tracking_requires_an_imei_number(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/reports', $this->validPayload([
            'tracking_method' => PhoneReport::METHOD_IMEI,
            'imei' => '',
        ]))->assertSessionHasErrors('imei');

        $this->assertDatabaseCount('phone_reports', 0);
    }

    public function test_phone_number_tracking_requires_a_phone_number(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/reports', $this->validPayload([
            'tracking_method' => PhoneReport::METHOD_PHONE_NUMBER,
            'phone_number' => '',
        ]))->assertSessionHasErrors('phone_number');

        $this->assertDatabaseCount('phone_reports', 0);
    }

    public function test_submitting_a_report_starts_the_demo_simulation(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/reports', $this->validPayload());

        $report = PhoneReport::firstOrFail();

        $response->assertRedirect(route('reports.payment.show', $report));

        $this->assertSame($user->id, $report->user_id);
        $this->assertSame(PhoneReport::STATUS_PAUSED, $report->simulation_status);
        $this->assertNull($report->paid_at);
        $this->assertNull($report->current_latitude);
        $this->assertNull($report->current_longitude);
        $this->assertNull($report->next_update_at);
        $this->assertDatabaseCount('location_history', 0);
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

    public function test_payment_page_asks_for_the_tracking_fee(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/reports', $this->validPayload());

        $report = PhoneReport::firstOrFail();

        $this->actingAs($user)->get(route('reports.payment.show', $report))
            ->assertOk()
            ->assertSee('Pay ₦25,000 to continue tracking')
            ->assertSee('Paystack');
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

        $user = User::factory()->create();

        $this->actingAs($user)->post('/reports', $this->validPayload());

        $report = PhoneReport::firstOrFail();

        $response = $this->actingAs($user)->post(route('reports.payment.pay', $report));

        $response->assertRedirect('https://checkout.paystack.com/test-auth');

        $report->refresh();

        $this->assertNotNull($report->payment_reference);
        $this->assertNull($report->paid_at);
        $this->assertSame(PhoneReport::STATUS_PAUSED, $report->simulation_status);
        $this->assertDatabaseCount('location_history', 0);

        Http::assertSent(function ($request) use ($user, $report) {
            return $request->url() === 'https://api.paystack.co/transaction/initialize'
                && $request->method() === 'POST'
                && $request->hasHeader('Authorization', 'Bearer sk_test_fake')
                && $request['email'] === $user->email
                && (int) $request['amount'] === PhoneReport::TRACKING_FEE * 100
                && $request['reference'] === $report->payment_reference
                && $request['callback_url'] === route('reports.payment.callback', $report)
                && (int) $request['metadata']['report_id'] === $report->id;
        });
    }

    public function test_paystack_callback_verifies_payment_and_starts_tracking(): void
    {
        config(['services.paystack.secret' => 'sk_test_fake', 'services.paystack.base_url' => 'https://api.paystack.co']);

        $user = User::factory()->create();
        $report = $this->makeUnpaidReport($user, 'TMP-1-testref');

        Http::preventStrayRequests();
        Http::fake([
            'https://api.paystack.co/transaction/verify/TMP-1-testref' => Http::response([
                'status' => true,
                'message' => 'Verification successful',
                'data' => [
                    'status' => 'success',
                    'reference' => 'TMP-1-testref',
                    'amount' => PhoneReport::TRACKING_FEE * 100,
                    'currency' => 'NGN',
                    'metadata' => ['report_id' => $report->id],
                ],
            ]),
        ]);

        $response = $this->actingAs($user)->get(route('reports.payment.callback', [
            'report' => $report,
            'reference' => 'TMP-1-testref',
        ]));

        $response->assertRedirect(route('reports.show', $report));

        $report->refresh();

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

        Http::assertSent(fn ($request) => $request->url() === 'https://api.paystack.co/transaction/verify/TMP-1-testref'
            && $request->hasHeader('Authorization', 'Bearer sk_test_fake'));
    }

    public function test_failed_paystack_verification_keeps_the_report_unpaid(): void
    {
        config(['services.paystack.secret' => 'sk_test_fake', 'services.paystack.base_url' => 'https://api.paystack.co']);

        $user = User::factory()->create();
        $report = $this->makeUnpaidReport($user, 'TMP-fail-ref');

        Http::preventStrayRequests();
        Http::fake([
            'https://api.paystack.co/transaction/verify/TMP-fail-ref' => Http::response([
                'status' => true,
                'message' => 'Verification successful',
                'data' => [
                    'status' => 'failed',
                    'reference' => 'TMP-fail-ref',
                    'amount' => PhoneReport::TRACKING_FEE * 100,
                    'currency' => 'NGN',
                ],
            ]),
        ]);

        $this->actingAs($user)->get(route('reports.payment.callback', [
            'report' => $report,
            'reference' => 'TMP-fail-ref',
        ]))->assertRedirect(route('reports.payment.show', $report));

        $report->refresh();

        $this->assertNull($report->paid_at);
        $this->assertSame(PhoneReport::STATUS_PAUSED, $report->simulation_status);
        $this->assertDatabaseCount('location_history', 0);
    }

    public function test_callback_rejects_a_reference_that_does_not_match_the_report(): void
    {
        config(['services.paystack.secret' => 'sk_test_fake', 'services.paystack.base_url' => 'https://api.paystack.co']);

        Http::fake();

        $user = User::factory()->create();
        $report = $this->makeUnpaidReport($user, 'TMP-expected-ref');

        $this->actingAs($user)->get(route('reports.payment.callback', [
            'report' => $report,
            'reference' => 'TMP-other-ref',
        ]))->assertRedirect(route('reports.payment.show', $report));

        Http::assertNothingSent();

        $report->refresh();

        $this->assertNull($report->paid_at);
        $this->assertSame(PhoneReport::STATUS_PAUSED, $report->simulation_status);
        $this->assertDatabaseCount('location_history', 0);
    }

    public function test_callback_rejects_a_payment_with_the_wrong_amount(): void
    {
        config(['services.paystack.secret' => 'sk_test_fake', 'services.paystack.base_url' => 'https://api.paystack.co']);

        $user = User::factory()->create();
        $report = $this->makeUnpaidReport($user, 'TMP-low-ref');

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

        $this->actingAs($user)->get(route('reports.payment.callback', [
            'report' => $report,
            'reference' => 'TMP-low-ref',
        ]))->assertRedirect(route('reports.payment.show', $report));

        $report->refresh();

        $this->assertNull($report->paid_at);
        $this->assertDatabaseCount('location_history', 0);
    }

    public function test_unpaid_reports_cannot_open_the_tracking_page(): void
    {
        $user = User::factory()->create();

        $report = $this->makeUnpaidReport($user, 'TMP-unpaid-ref');

        $this->actingAs($user)->get(route('reports.show', $report))
            ->assertRedirect(route('reports.payment.show', $report));

        $this->actingAs($user)->getJson(route('reports.tracking-data', $report))
            ->assertForbidden();
    }

    public function test_report_validation_rejects_invalid_input(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/reports', $this->validPayload([
            'phone_number' => '12345',
            'imei' => 'abc123',
            'demo_reference' => '12345678901',
            'state' => 'Atlantis',
            'stolen_at' => now()->addDay()->toDateString(),
        ]))->assertSessionHasErrors(['phone_number', 'imei', 'demo_reference', 'state', 'stolen_at']);

        $this->assertDatabaseCount('phone_reports', 0);
    }

    public function test_reports_cannot_be_submitted_for_states_without_active_demo_locations(): void
    {
        $user = User::factory()->create();

        DemoLocation::where('state', 'Lagos')->update(['is_active' => false]);

        $this->actingAs($user)->post('/reports', $this->validPayload())
            ->assertSessionHasErrors('state');

        $this->assertDatabaseCount('phone_reports', 0);
    }

    public function test_users_can_only_view_their_own_reports(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $report = $this->makeReport($owner);

        $this->actingAs($owner)->get(route('reports.show', $report))->assertOk();

        $this->actingAs($other)->get(route('reports.show', $report))
            ->assertForbidden()
            ->assertSee('Access denied');

        $this->actingAs($other)->getJson(route('reports.tracking-data', $report))->assertForbidden();
    }

    public function test_tracking_data_returns_the_latest_state(): void
    {
        $user = User::factory()->create();
        $report = $this->makeReport($user);

        $this->actingAs($user)->getJson(route('reports.tracking-data', $report))
            ->assertOk()
            ->assertJson([
                'report_id' => $report->id,
                'simulation_status' => PhoneReport::STATUS_ACTIVE,
                'last_history_id' => $report->locationHistory()->max('id'),
            ]);
    }

    public function test_the_owner_can_mark_a_report_as_recovered(): void
    {
        $user = User::factory()->create();
        $report = $this->makeReport($user);

        $this->actingAs($user)->patch(route('reports.complete', $report))
            ->assertRedirect(route('reports.show', $report));

        $report->refresh();

        $this->assertSame(PhoneReport::STATUS_COMPLETED, $report->simulation_status);
        $this->assertNotNull($report->completed_at);
        $this->assertNull($report->next_update_at);
    }

    public function test_the_reports_index_can_be_filtered_by_status(): void
    {
        $user = User::factory()->create();
        $active = $this->makeReport($user, ['phone_model' => 'Galaxy S24'], PhoneReport::STATUS_ACTIVE);
        $paused = $this->makeReport($user, ['phone_model' => 'Camon 30'], PhoneReport::STATUS_PAUSED);

        $this->actingAs($user)->get(route('reports.index', ['status' => 'paused']))
            ->assertOk()
            ->assertSee($paused->report_code)
            ->assertDontSee($active->report_code);
    }
}
