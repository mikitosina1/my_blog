<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

/**
 * Maps application events to listeners and configures event discovery.
 */
class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [Registered::class => [SendEmailVerificationNotification::class]];

    /**
     * Registers application event services.
     *
     * @return void
     */
    public function boot(): void
    {
        //
    }

    /**
     * Determines whether events and listeners are discovered automatically.
     *
     * @return bool False because this application uses explicit event mappings.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
