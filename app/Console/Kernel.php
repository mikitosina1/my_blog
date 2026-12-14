<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

/**
 * Configures scheduled tasks and console command registration.
 */
class Kernel extends ConsoleKernel
{
    /**
     * Defines the application's scheduled tasks.
     *
     * @param  Schedule  $schedule  The task scheduler.
     * @return void
     */
    protected function schedule(Schedule $schedule): void
    {
        // $schedule->command('inspire')->hourly();
    }

    /**
     * Loads application commands and the console route definitions.
     *
     * @return void
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
