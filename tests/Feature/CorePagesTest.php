<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CorePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_core_pages_render_the_react_mount_point(): void
    {
        $this->withoutVite();

        foreach (['/', '/about', '/login', '/register'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('<div id="app"></div>', false);
        }
    }

    public function test_settings_page_requires_authentication_and_renders_for_a_user(): void
    {
        $this->get('/settings')->assertRedirect('/login');

        $this->withoutVite()
            ->actingAs(User::factory()->user()->create())
            ->get('/settings')
            ->assertOk()
            ->assertSee('<div id="app"></div>', false);
    }
}
