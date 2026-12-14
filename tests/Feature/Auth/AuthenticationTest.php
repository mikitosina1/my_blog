<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_serves_the_react_application(): void
    {
        $this->withoutVite()
            ->get('/login')
            ->assertOk()
            ->assertSee('<div id="app"></div>', false);
    }

    public function test_user_can_log_in_through_the_api(): void
    {
        $user = User::factory()->user()->create();

        $this->withHeader('Origin', config('app.url'))
            ->postJson('/api/v1/auth/login', [
                'email' => $user->email,
                'password' => 'password',
            ])
            ->assertOk()
            ->assertJsonPath('data.email', $user->email);

        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_api_login_credentials_are_rejected(): void
    {
        $user = User::factory()->user()->create();

        $this->withHeader('Origin', config('app.url'))
            ->postJson('/api/v1/auth/login', [
                'email' => $user->email,
                'password' => 'wrong-password',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');

        $this->assertGuest('web');
    }

    public function test_authenticated_user_can_log_out_through_the_api(): void
    {
        $user = User::factory()->user()->create();
        $this->withHeader('Origin', config('app.url'))
            ->postJson('/api/v1/auth/login', [
                'email' => $user->email,
                'password' => 'password',
            ])
            ->assertOk();

        $this->withHeader('Origin', config('app.url'))
            ->postJson('/api/v1/auth/logout')
            ->assertOk()
            ->assertJson(['message' => 'Logged out.']);

        $this->assertGuest('web');
    }
}
