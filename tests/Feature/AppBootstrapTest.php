<?php

namespace Tests\Feature;

use Tests\TestCase;

class AppBootstrapTest extends TestCase
{
    public function test_bootstrap_api_returns_core_translations_and_module_state(): void
    {
        $this->getJson('/api/v1/app/bootstrap')
            ->assertOk()
            ->assertJsonStructure([
                'locale',
                'enabledModules',
                'translations' => [
                    'core' => [
                        'aside',
                        'home',
                        'about',
                        'basic',
                        'user_cloud',
                        'auth',
                        'register',
                        'errors',
                    ],
                ],
                'modules',
            ]);
    }
}
