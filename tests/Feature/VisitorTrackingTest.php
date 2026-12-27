<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\WebsiteVisit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class VisitorTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_device_is_counted_once_per_day_and_again_on_a_new_day(): void
    {
        $this->get('/')->assertOk();

        $visit = WebsiteVisit::firstOrFail();

        $this->assertTrue(Str::isUuid($visit->visitor_id));
        $this->assertDatabaseCount('website_visits', 1);

        $this->withCookie('tmp_visitor', $visit->visitor_id)->get('/')->assertOk();
        $this->assertDatabaseCount('website_visits', 1);

        $this->withCookie('tmp_visitor', (string) Str::uuid())->get('/')->assertOk();
        $this->assertDatabaseCount('website_visits', 2);

        $this->travel(1)->days();

        $this->withCookie('tmp_visitor', $visit->visitor_id)->get('/')->assertOk();
        $this->assertDatabaseCount('website_visits', 3);
        $this->assertSame(1, WebsiteVisit::whereDate('visited_date', today())->count());
        $this->assertSame(2, WebsiteVisit::whereDate('visited_date', today()->subDay())->count());
    }

    public function test_admin_dashboard_shows_today_visitors_and_total_visits(): void
    {
        WebsiteVisit::create(['visitor_id' => (string) Str::uuid(), 'visited_date' => today()->toDateString()]);
        WebsiteVisit::create(['visitor_id' => (string) Str::uuid(), 'visited_date' => today()->toDateString()]);
        WebsiteVisit::create(['visitor_id' => (string) Str::uuid(), 'visited_date' => today()->subDay()->toDateString()]);

        $admin = AdminUser::create([
            'name' => 'Test Admin',
            'email' => 'visitors-admin@example.com',
            'password' => 'AdminPass@12345',
        ]);

        $this->actingAs($admin, 'admin')->get('/admin')
            ->assertOk()
            ->assertSee('Visitors today')
            ->assertSee('3 total visits')
            ->assertViewHas('stats', fn ($stats) => $stats['visitors_today'] === 2 && $stats['total_visits'] === 3);

        $this->assertDatabaseCount('website_visits', 3);
    }
}
