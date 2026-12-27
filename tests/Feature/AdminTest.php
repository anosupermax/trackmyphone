<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\DemoLocation;
use App\Models\PhoneReport;
use App\Models\User;
use App\Services\DemoTrackingService;
use Database\Seeders\DemoLocationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesPhoneReports;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use CreatesPhoneReports, RefreshDatabase;

    private AdminUser $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DemoLocationSeeder::class);

        $this->admin = AdminUser::create([
            'name' => 'Test Admin',
            'email' => 'admin@example.com',
            'password' => 'AdminPass@12345',
        ]);
    }

    private function asAdmin(): static
    {
        return $this->actingAs($this->admin, 'admin');
    }

    public function test_admin_pages_render(): void
    {
        $user = User::factory()->create(['full_name' => 'Ada Obi', 'email' => 'ada@example.com']);
        $active = $this->makeReport($user, ['phone_model' => 'Galaxy S24'], PhoneReport::STATUS_ACTIVE);
        $paused = $this->makeReport($user, ['phone_model' => 'Camon 30', 'state' => 'Rivers', 'city' => 'Port Harcourt'], PhoneReport::STATUS_PAUSED);
        $this->makeReport($user, ['phone_model' => 'Note 40', 'state' => 'Kano', 'city' => 'Kano'], PhoneReport::STATUS_COMPLETED);

        $this->asAdmin()->get('/admin')
            ->assertOk()
            ->assertSee('Admin Dashboard')
            ->assertSee('Recent phone reports')
            ->assertSee($active->report_code);

        $this->asAdmin()->get('/admin/users')
            ->assertOk()
            ->assertSee('ada@example.com')
            ->assertSee('Registered Users');

        $this->asAdmin()->get('/admin/users?q=ada&status=active')
            ->assertOk()
            ->assertSee('ada@example.com');

        $this->asAdmin()->get('/admin/reports')
            ->assertOk()
            ->assertSee('All submitted reports')
            ->assertSee($paused->report_code);

        $this->asAdmin()->get('/admin/reports?status=paused&state=Rivers&q='.urlencode($paused->report_code))
            ->assertOk()
            ->assertSee($paused->report_code)
            ->assertDontSee($active->report_code);

        $this->asAdmin()->get(route('admin.reports.show', $paused))
            ->assertOk()
            ->assertSee('Sample map')
            ->assertSee('tracking-map-data')
            ->assertSee('ada@example.com');

        $this->asAdmin()->get('/admin/tracking-sessions')
            ->assertOk()
            ->assertSee('Tracking sessions')
            ->assertSee($paused->report_code);

        $this->asAdmin()->get('/admin/location-history')
            ->assertOk()
            ->assertSee('Sample location updates')
            ->assertSee($active->report_code);

        $this->asAdmin()->get('/admin/locations')
            ->assertOk()
            ->assertSee('Predefined cities')
            ->assertSee('Coverage by state')
            ->assertSee('Lagos')
            ->assertSee('Showing');

        $this->asAdmin()->get('/admin/locations?state=Lagos&status=active&q=Ikeja')
            ->assertOk()
            ->assertSee('Ikeja');

        $this->asAdmin()->get('/admin/locations/create')
            ->assertOk()
            ->assertSee('New location');

        $location = DemoLocation::where('city', 'Ikeja')->firstOrFail();

        $this->asAdmin()->get(route('admin.locations.edit', $location))
            ->assertOk()
            ->assertSee('Danger zone')
            ->assertSee('Ikeja');

        $this->asAdmin()->get('/admin/administrators')
            ->assertOk()
            ->assertSee('Administrator accounts')
            ->assertSee('admin@example.com')
            ->assertSee('Signed in');
    }

    public function test_admin_can_delete_other_administrators_but_not_themselves(): void
    {
        $other = AdminUser::create([
            'name' => 'Second Admin',
            'email' => 'second-admin@example.com',
            'password' => 'AdminPass@12345',
        ]);

        $this->asAdmin()->get('/admin/administrators')
            ->assertOk()
            ->assertSee('admin@example.com')
            ->assertSee($other->email)
            ->assertSee('Second Admin');

        $this->asAdmin()->from('/admin/administrators')
            ->delete(route('admin.administrators.destroy', $this->admin))
            ->assertRedirect('/admin/administrators')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('admin_users', ['id' => $this->admin->id]);

        $this->asAdmin()->delete(route('admin.administrators.destroy', $other))
            ->assertRedirect(route('admin.administrators.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('admin_users', ['id' => $other->id]);
        $this->assertDatabaseHas('admin_users', ['id' => $this->admin->id]);
    }

    public function test_admin_can_toggle_and_delete_users(): void
    {
        $user = User::factory()->create(['full_name' => 'Ada Obi']);
        $this->makeReport($user);

        $this->asAdmin()->from('/admin/users')
            ->patch(route('admin.users.toggle', $user))
            ->assertRedirect('/admin/users')
            ->assertSessionHas('status');

        $this->assertFalse($user->fresh()->is_active);

        $this->asAdmin()->from('/admin/users')
            ->patch(route('admin.users.toggle', $user))
            ->assertRedirect('/admin/users');

        $this->assertTrue($user->fresh()->is_active);

        $this->asAdmin()->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertDatabaseCount('phone_reports', 0);
    }

    public function test_admin_can_pause_reactivate_complete_and_delete_reports(): void
    {
        $user = User::factory()->create();
        $report = $this->makeReport($user);

        $this->asAdmin()->from('/admin/reports')
            ->patch(route('admin.reports.toggle', $report))
            ->assertRedirect('/admin/reports')
            ->assertSessionHas('status');

        $report->refresh();
        $this->assertSame(PhoneReport::STATUS_PAUSED, $report->simulation_status);
        $this->assertNull($report->next_update_at);

        $this->asAdmin()->from('/admin/reports')
            ->patch(route('admin.reports.toggle', $report))
            ->assertRedirect('/admin/reports');

        $report->refresh();
        $this->assertSame(PhoneReport::STATUS_ACTIVE, $report->simulation_status);
        $this->assertNotNull($report->next_update_at);

        $this->asAdmin()->from('/admin/reports')
            ->patch(route('admin.reports.complete', $report))
            ->assertRedirect('/admin/reports');

        $report->refresh();
        $this->assertSame(PhoneReport::STATUS_COMPLETED, $report->simulation_status);
        $this->assertNotNull($report->completed_at);

        $this->asAdmin()->from('/admin/reports')
            ->patch(route('admin.reports.toggle', $report))
            ->assertSessionHas('error');

        $this->assertSame(PhoneReport::STATUS_COMPLETED, $report->fresh()->simulation_status);

        $this->asAdmin()->delete(route('admin.reports.destroy', $report))
            ->assertRedirect(route('admin.reports.index'));

        $this->assertDatabaseMissing('phone_reports', ['id' => $report->id]);
        $this->assertDatabaseCount('location_history', 0);
    }

    public function test_admin_can_delete_tracking_sessions(): void
    {
        $user = User::factory()->create();
        $report = $this->makeReport($user);

        $this->assertGreaterThan(0, $report->locationHistory()->count());

        $this->asAdmin()->from('/admin/tracking-sessions')
            ->delete(route('admin.sessions.destroy', $report))
            ->assertRedirect('/admin/tracking-sessions')
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('phone_reports', ['id' => $report->id]);
        $this->assertDatabaseMissing('location_history', ['phone_report_id' => $report->id]);
    }

    public function test_admin_can_delete_location_history_updates(): void
    {
        $user = User::factory()->create();
        $report = $this->makeReport($user);

        app(DemoTrackingService::class)->advance($report, null, true);
        $report->refresh();

        $this->assertSame(2, $report->locationHistory()->count());

        $first = $report->locationHistory()->reorder('update_number', 'asc')->firstOrFail();
        $latest = $report->locationHistory()->reorder('update_number', 'desc')->firstOrFail();

        $this->asAdmin()->from('/admin/location-history')
            ->delete(route('admin.history.destroy', $latest))
            ->assertRedirect('/admin/location-history')
            ->assertSessionHas('status');

        $report->refresh();

        $this->assertDatabaseMissing('location_history', ['id' => $latest->id]);
        $this->assertSame($first->demo_location_id, $report->current_demo_location_id);
        $this->assertSame($first->city, $report->current_city);
        $this->assertEquals($first->latitude, $report->current_latitude);

        $this->asAdmin()->from('/admin/location-history')
            ->delete(route('admin.history.destroy', $first))
            ->assertRedirect('/admin/location-history');

        $report->refresh();

        $this->assertDatabaseCount('location_history', 0);
        $this->assertNull($report->current_demo_location_id);
        $this->assertNull($report->current_city);
        $this->assertNull($report->current_latitude);
        $this->assertNull($report->current_longitude);
        $this->assertNull($report->last_simulated_at);
    }

    public function test_admin_can_create_update_toggle_and_delete_demo_locations(): void
    {
        $this->asAdmin()->post('/admin/locations', [
            'state' => 'Lagos',
            'city' => 'Epe',
            'latitude' => 6.5844,
            'longitude' => 3.9822,
            'is_active' => '1',
        ])->assertRedirect(route('admin.locations.index'));

        $location = DemoLocation::where('city', 'Epe')->firstOrFail();
        $this->assertTrue($location->is_active);
        $this->assertSame('Lagos', $location->state);

        $this->asAdmin()->post('/admin/locations', [
            'state' => 'Lagos',
            'city' => 'Epe',
            'latitude' => 6.5844,
            'longitude' => 3.9822,
        ])->assertSessionHasErrors('city');

        $this->asAdmin()->post('/admin/locations', [
            'state' => 'Lagos',
            'city' => 'Outside Nigeria',
            'latitude' => 51.5074,
            'longitude' => 3.9822,
        ])->assertSessionHasErrors('latitude');

        $this->asAdmin()->put(route('admin.locations.update', $location), [
            'state' => 'Lagos',
            'city' => 'Epe Town',
            'latitude' => 6.585,
            'longitude' => 3.983,
            'is_active' => '1',
        ])->assertRedirect(route('admin.locations.index'));

        $location->refresh();
        $this->assertSame('Epe Town', $location->city);

        $this->asAdmin()->from('/admin/locations')
            ->patch(route('admin.locations.toggle', $location))
            ->assertRedirect('/admin/locations');

        $this->assertFalse($location->fresh()->is_active);

        $this->asAdmin()->from('/admin/locations')
            ->patch(route('admin.locations.toggle', $location))
            ->assertRedirect('/admin/locations');

        $this->assertTrue($location->fresh()->is_active);

        $this->asAdmin()->delete(route('admin.locations.destroy', $location))
            ->assertRedirect(route('admin.locations.index'));

        $this->assertDatabaseMissing('demo_locations', ['id' => $location->id]);
    }

    public function test_the_last_active_location_in_a_state_cannot_be_disabled_or_deleted(): void
    {
        $locations = DemoLocation::where('state', 'Ekiti')->orderBy('id')->get();
        $keeper = $locations->first();
        DemoLocation::where('state', 'Ekiti')->where('id', '!=', $keeper->id)->update(['is_active' => false]);

        $this->asAdmin()->from('/admin/locations')
            ->patch(route('admin.locations.toggle', $keeper))
            ->assertRedirect('/admin/locations')
            ->assertSessionHas('error');

        $this->assertTrue($keeper->fresh()->is_active);

        $this->asAdmin()->from('/admin/locations')
            ->delete(route('admin.locations.destroy', $keeper))
            ->assertRedirect('/admin/locations')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('demo_locations', ['id' => $keeper->id]);
    }
}
