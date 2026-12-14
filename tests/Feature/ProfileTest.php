<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_available_to_a_verified_user_and_uses_react(): void
    {
        $user = User::factory()->user()->create();

        $this->withoutVite()
            ->actingAs($user)
            ->get('/profile')
            ->assertOk()
            ->assertSee('<div id="app"></div>', false);
    }

    public function test_guest_is_redirected_from_profile_page_to_login(): void
    {
        $this->get('/profile')->assertRedirect('/login');
    }

    public function test_current_user_api_returns_the_authenticated_user(): void
    {
        $user = User::factory()->user()->create();

        $this->actingAs($user)
            ->getJson('/api/v1/me')
            ->assertOk()
            ->assertJsonPath('data.id', $user->id)
            ->assertJsonPath('data.email', $user->email);
    }

    public function test_current_user_api_rejects_a_guest(): void
    {
        $this->assertGuest('web');
    }

    public function test_profile_information_can_be_updated_through_the_api(): void
    {
        $user = User::factory()->user()->create();

        $this->actingAs($user)
            ->withHeader('Origin', config('app.url'))
            ->patchJson('/api/v1/me', [
                'name' => 'Updated Name',
                'lastname' => 'Updated Lastname',
                'email' => 'updated@example.com',
            ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Updated Name')
            ->assertJsonPath('data.email', 'updated@example.com')
            ->assertJsonPath('data.email_verified', false);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
            'lastname' => 'Updated Lastname',
            'email' => 'updated@example.com',
            'email_verified_at' => null,
        ]);
    }

    public function test_profile_update_rejects_an_email_used_by_another_user(): void
    {
        $user = User::factory()->user()->create();
        $otherUser = User::factory()->user()->create();

        $this->actingAs($user)
            ->withHeader('Origin', config('app.url'))
            ->patchJson('/api/v1/me', [
                'name' => 'Updated Name',
                'email' => $otherUser->email,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');

        $this->assertSame($user->email, $user->fresh()->email);
    }

    public function test_profile_update_keeps_email_verified_when_email_does_not_change(): void
    {
        $user = User::factory()->user()->create();

        $this->actingAs($user)
            ->withHeader('Origin', config('app.url'))
            ->patchJson('/api/v1/me', [
                'name' => 'Updated Name',
                'email' => $user->email,
            ])
            ->assertOk()
            ->assertJsonPath('data.email_verified', true);

        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account_with_their_password(): void
    {
        $user = User::factory()->user()->create();
        $this->withHeader('Origin', config('app.url'))
            ->postJson('/api/v1/auth/login', [
                'email' => $user->email,
                'password' => 'password',
            ])
            ->assertOk();

        $this->withHeader('Origin', config('app.url'))
            ->deleteJson('/api/v1/me', ['password' => 'password'])
            ->assertOk()
            ->assertJson(['message' => 'Account deleted.']);

        $this->assertGuest('web');
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_user_cannot_delete_their_account_with_an_invalid_password(): void
    {
        $user = User::factory()->user()->create();

        $this->actingAs($user)
            ->withHeader('Origin', config('app.url'))
            ->deleteJson('/api/v1/me', ['password' => 'wrong-password'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('password');

        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }
}
