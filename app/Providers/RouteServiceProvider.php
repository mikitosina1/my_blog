<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

/**
 * Configures application routes and API request rate limiting.
 */
class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to application's "home" route.
     *
     * @var string
     */
    public const string HOME = '/';

    /**
     * The path to application's "about" route.
     *
     * @var string
     */
    public const string ABOUT = '/about';

    /**
     * Configures API rate limiting and registers the web and API route groups.
     *
     * @return void
     */
    public function boot(): void
    {
        RateLimiter::for('api', static function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        $this->routes(function () {
            Route::middleware('api')->prefix('api')->group(base_path('routes/api.php'));

            Route::middleware('web')->group(base_path('routes/web.php'));
        });
    }
}
