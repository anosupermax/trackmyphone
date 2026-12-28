<?php

namespace Tests\Feature;

use Database\Seeders\DemoLocationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DemoLocationSeeder::class);
    }

    public function test_home_page_renders_with_tracking_id_search(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Your Instant Tracking');
        $response->assertSee('What is Track My Phone?');
        $response->assertSee('Enter your tracking ID');
        $response->assertSee('name="tracking_id"', false);
        $response->assertSee(route('about'));
        $response->assertSee(route('contact'));
        $response->assertSee(route('reports.create'));
        $response->assertDontSee('Log in');
        $response->assertDontSee('Create account');
    }

    public function test_public_pages_render(): void
    {
        $this->get('/about')->assertOk()->assertSee('About Track My Phone');
        $this->get('/contact')->assertOk()->assertSee('Contact Us');
        $this->get('/start-tracking')->assertOk()->assertSee('Start Tracking');
        $this->get('/track')->assertOk()->assertSee('home-map-data')->assertSee('Track Your Report')->assertSee('Tracking ID');
        $this->get('/faq')->assertOk()->assertSee('Frequently Asked Questions');
    }

    public function test_start_tracking_form_is_public(): void
    {
        $this->get('/reports/create')
            ->assertOk()
            ->assertSee('Start Tracking')
            ->assertSee('Continue');
    }

    public function test_track_page_shows_an_error_for_an_unknown_tracking_id(): void
    {
        $this->get('/track?tracking_id=TMP-DOESNOTEXIST')
            ->assertOk()
            ->assertSee('No tracking record was found for that tracking ID.');
    }

    public function test_public_registration_and_login_pages_are_gone(): void
    {
        $this->get('/login')->assertNotFound();
        $this->get('/register')->assertNotFound();
        $this->get('/forgot-password')->assertNotFound();
        $this->get('/admin/login')->assertOk()->assertSee('Administrator sign in');
    }

    public function test_unknown_pages_show_the_custom_404_page(): void
    {
        $this->get('/this-page-does-not-exist')
            ->assertNotFound()
            ->assertSee('Page not found')
            ->assertSee('404');
    }

    public function test_guest_admin_requests_are_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/reports')->assertRedirect('/admin/login');
    }
}
