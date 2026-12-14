<?php

namespace App\Providers;

use App\Contracts\ModuleAuthorization;
use App\Contracts\ModulePermissionStorage;
use App\Services\ModuleAuthorizationService;
use App\Services\ModulePermissionStorageService;
use Illuminate\Support\ServiceProvider;

/**
 * Registers application-wide services and initializes shared configuration.
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Registers application service bindings in the container.
     *
     * @return void
     */
    public function register(): void
    {
        $this->app->singleton(ModulePermissionStorage::class, ModulePermissionStorageService::class);

        $this->app->singleton(ModuleAuthorization::class, ModuleAuthorizationService::class);
    }

    /**
     * Defines configuration required by application services.
     *
     * @return void
     */
    public function boot(): void
    {
        if (! \defined('K_PATH_FONTS')) {
            \define(
                'K_PATH_FONTS',
                base_path('vendor/tecnickcom/tc-lib-pdf-font/target/fonts/custom')
            );
        }
    }
}
