<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustHosts as Middleware;

/**
 * Restricts requests to host names associated with the configured application URL.
 */
class TrustHosts extends Middleware
{
    /**
     * Returns the host patterns trusted by the application.
     *
     * @return array<int, string|null> Trusted host patterns.
     */
    public function hosts(): array
    {
        return [$this->allSubdomainsOfApplicationUrl(),];
    }
}
