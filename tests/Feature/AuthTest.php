<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_register(): void
    {
        $response = $this->post('/register', [
            'full_name' => 'Ada Obi',
            'phone' => '08031234567',
            'email' => 'ada@example.com',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', [
            'email' => 'ada@example.com',
            'full_name' => 'Ada Obi',
            'is_active' => true,
        ]);

        $this->assertTrue(Hash::check('Secret1234', User::where('email', 'ada@example.com')->value('password')));
    }

    public function test_registration_rejects_mismatched_passwords(): void
    {
        $this->post('/register', [
            'full_name' => 'Ada Obi',
            'phone' => '08031234567',
            'email' => 'ada@example.com',
            'password' => 'Secret1234',
            'password_confirmation' => 'Different1234',
        ])->assertSessionHasErrors('password');

        $this->assertGuest();
    }

    public function test_a_user_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'ada@example.com',
            'password' => 'Secret1234',
        ]);

        $this->post('/login', [
            'email' => 'ada@example.com',
            'password' => 'Secret1234',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_login_fails_with_wrong_credentials(): void
    {
        User::factory()->create(['email' => 'ada@example.com']);

        $this->post('/login', [
            'email' => 'ada@example.com',
            'password' => 'WrongPassword1',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_deactivated_users_cannot_login(): void
    {
        User::factory()->create([
            'email' => 'blocked@example.com',
            'password' => 'Secret1234',
            'is_active' => false,
        ]);

        $this->post('/login', [
            'email' => 'blocked@example.com',
            'password' => 'Secret1234',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_deactivated_users_are_logged_out_of_existing_sessions(): void
    {
        $user = User::factory()->create(['is_active' => false]);

        $this->actingAs($user)->get('/dashboard')->assertRedirect(route('login'));
        $this->assertGuest();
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
