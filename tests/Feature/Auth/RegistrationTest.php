<?php

namespace Tests\Feature\Auth;

use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_page_serves_the_react_application(): void
    {
        $this->withoutVite()
            ->get('/register')
            ->assertOk()
            ->assertSee('<div id="app"></div>', false);
    }

    public function test_new_user_can_register_through_the_api(): void
    {
        Event::fake([Registered::class]);

        $this->withHeader('Origin', 'http://localhost')
            ->postJson('/api/v1/auth/register', [
                'name' => 'Test User',
                'lastname' => 'Example',
                'email' => 'test@example.com',
                'password' => 'password',
                'password_confirmation' => 'password',
            ])
            ->assertCreated()
            ->assertJsonPath('data.name', 'Test User')
            ->assertJsonPath('data.email', 'test@example.com');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'Test User',
            'lastname' => 'Example',
            'email' => 'test@example.com',
            'email_verified_at' => null,
        ]);
        Event::assertDispatched(Registered::class);
    }

    public function test_registration_rejects_invalid_input(): void
    {
        $this->withHeader('Origin', 'http://localhost')
            ->postJson('/api/v1/auth/register', [
                'name' => 'A',
                'email' => 'not-an-email',
                'password' => 'short',
                'password_confirmation' => 'different',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'password']);

        $this->assertGuest();
    }
}
