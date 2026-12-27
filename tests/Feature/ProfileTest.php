<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_renders(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/profile')
            ->assertOk()
            ->assertSee('Profile details')
            ->assertSee('Change password')
            ->assertSee($user->email);
    }

    public function test_a_user_can_update_their_profile(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/profile', [
            'full_name' => 'New Name',
            'phone' => '08099887766',
            'email' => 'new@example.com',
        ])->assertRedirect(route('profile.edit'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'full_name' => 'New Name',
            'phone' => '08099887766',
            'email' => 'new@example.com',
        ]);
    }

    public function test_profile_update_rejects_an_email_taken_by_another_user(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);
        $user = User::factory()->create();

        $this->actingAs($user)->put('/profile', [
            'full_name' => 'New Name',
            'phone' => '08099887766',
            'email' => 'taken@example.com',
        ])->assertSessionHasErrors('email');
    }

    public function test_a_user_can_change_their_password(): void
    {
        $user = User::factory()->create(['password' => 'Password123']);

        $this->actingAs($user)->put('/profile/password', [
            'current_password' => 'Password123',
            'password' => 'NewSecret456',
            'password_confirmation' => 'NewSecret456',
        ])->assertRedirect(route('profile.edit'));

        $this->assertTrue(Hash::check('NewSecret456', $user->fresh()->password));
    }

    public function test_password_change_requires_the_correct_current_password(): void
    {
        $user = User::factory()->create(['password' => 'Password123']);

        $this->actingAs($user)->put('/profile/password', [
            'current_password' => 'WrongPassword1',
            'password' => 'NewSecret456',
            'password_confirmation' => 'NewSecret456',
        ])->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('Password123', $user->fresh()->password));
    }
}
