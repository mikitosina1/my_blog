<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

/**
 * Redirects unauthenticated browser requests to login while preserving JSON behavior.
 */
class Authenticate extends Middleware
{
    /**
     * Determines where an unauthenticated request should be redirected.
     *
     * @param  Request  $request  The incoming HTTP request.
     * @return string|null The login route for browser requests, or null for JSON requests.
     */
    protected function redirectTo(Request $request): ?string
    {
        return $request->expectsJson() ? null : route('login');
    }
}
