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

    public function test_home_page_renders_with_demo_locations(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Your Instant Tracking');
        $response->assertSee('What is Track My Phone?');
        $response->assertSee(route('about'));
        $response->assertSee(route('contact'));
    }

    public function test_public_pages_render(): void
    {
        $this->get('/about')->assertOk()->assertSee('About Track My Phone');
        $this->get('/contact')->assertOk()->assertSee('Contact Us');
        $this->get('/start-tracking')->assertOk()->assertSee('Start Tracking');
        $this->get('/track')->assertOk()->assertSee('home-map-data')->assertSee('Track Your Report');
        $this->get('/faq')->assertOk()->assertSee('Frequently Asked Questions');
    }

    public function test_guest_auth_pages_render(): void
    {
        $this->get('/login')->assertOk()->assertSee('Welcome back');
        $this->get('/register')->assertOk()->assertSee('Create your account');
        $this->get('/forgot-password')->assertOk();
        $this->get('/admin/login')->assertOk()->assertSee('Administrator sign in');
    }

    public function test_guests_are_redirected_from_protected_pages(): void
    {
        foreach (['/dashboard', '/reports', '/reports/create', '/profile'] as $uri) {
            $this->get($uri)->assertRedirect('/login');
        }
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
