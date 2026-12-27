<?php

namespace Tests\Feature;

use App\Models\PhoneReport;
use App\Models\User;
use App\Services\DemoTrackingService;
use Database\Seeders\DemoLocationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesPhoneReports;
use Tests\TestCase;

class TrackingSimulationTest extends TestCase
{
    use CreatesPhoneReports, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DemoLocationSeeder::class);
    }

    public function test_the_command_advances_only_due_active_simulations(): void
    {
        $user = User::factory()->create();

        $due = $this->makeReport($user);
        $future = $this->makeReport($user, ['phone_model' => 'Camon 30']);
        $future->forceFill(['next_update_at' => now()->addMinutes(20)])->save();
        $paused = $this->makeReport($user, ['phone_model' => 'Note 40'], PhoneReport::STATUS_PAUSED);
        $completed = $this->makeReport($user, ['phone_model' => 'iPhone 15'], PhoneReport::STATUS_COMPLETED);

        $previousLocationId = $due->current_demo_location_id;

        $this->artisan('tracking:simulate')
            ->expectsOutputToContain('Processed 1 due demo tracking update(s).')
            ->assertSuccessful();

        $due->refresh();
        $this->assertSame(2, $due->locationHistory()->count());
        $this->assertDatabaseHas('location_history', [
            'phone_report_id' => $due->id,
            'update_number' => 2,
            'is_initial' => false,
            'is_simulated' => true,
            'state' => 'Lagos',
        ]);
        $this->assertNotSame($previousLocationId, $due->current_demo_location_id);
        $this->assertTrue($due->next_update_at->isFuture());

        $this->assertSame(1, $future->fresh()->locationHistory()->count());
        $this->assertSame(1, $paused->fresh()->locationHistory()->count());
        $this->assertSame(1, $completed->fresh()->locationHistory()->count());
    }

    public function test_advance_does_nothing_before_the_next_update_is_due(): void
    {
        $user = User::factory()->create();
        $report = $this->makeReport($user);
        $report->forceFill(['next_update_at' => now()->addMinutes(25)])->save();

        $result = app(DemoTrackingService::class)->advance($report);

        $this->assertNull($result);
        $this->assertSame(1, $report->fresh()->locationHistory()->count());
    }

    public function test_simulated_locations_stay_inside_the_reports_state_and_nigeria_bounds(): void
    {
        $user = User::factory()->create();
        $report = $this->makeReport($user, ['state' => 'Lagos', 'city' => 'Ikeja']);

        $service = app(DemoTrackingService::class);

        for ($i = 0; $i < 6; $i++) {
            $previousLocationId = $report->fresh()->current_demo_location_id;
            $service->advance($report, null, true);
            $this->assertNotSame($previousLocationId, $report->fresh()->current_demo_location_id);
        }

        $history = $report->locationHistory()->get();

        $this->assertCount(7, $history);

        foreach ($history as $point) {
            $this->assertSame('Lagos', $point->state);
            $this->assertGreaterThanOrEqual(config('tracking.nigeria_bounds.lat_min'), $point->latitude);
            $this->assertLessThanOrEqual(config('tracking.nigeria_bounds.lat_max'), $point->latitude);
            $this->assertGreaterThanOrEqual(config('tracking.nigeria_bounds.lng_min'), $point->longitude);
            $this->assertLessThanOrEqual(config('tracking.nigeria_bounds.lng_max'), $point->longitude);
        }

        $this->assertSame(range(1, 7), $history->pluck('update_number')->all());
    }
}
