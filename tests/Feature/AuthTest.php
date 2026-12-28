<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_registration_and_login_are_not_available(): void
    {
        foreach (['/register', '/login', '/forgot-password', '/dashboard', '/profile'] as $uri) {
            $this->get($uri)->assertNotFound();
        }

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Log in')
            ->assertDontSee('Create account');
    }

    public function test_an_admin_can_login_and_logout(): void
    {
        $admin = AdminUser::create([
            'name' => 'Test Admin',
            'email' => 'admin@example.com',
            'password' => 'AdminPass@12345',
        ]);

        $this->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'AdminPass@12345',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin, 'admin');

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest('admin');
    }

    public function test_admin_login_fails_with_wrong_credentials(): void
    {
        AdminUser::create([
            'name' => 'Test Admin',
            'email' => 'admin@example.com',
            'password' => 'AdminPass@12345',
        ]);

        $this->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'WrongPassword1',
        ])->assertSessionHasErrors('email');

        $this->assertGuest('admin');
    }

    public function test_a_normal_user_cannot_access_the_admin_console(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertRedirect(route('admin.login'));
    }
}
