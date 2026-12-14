<?php

namespace App\Http\Controllers\Api\V1;

use App\Services\AppBootstrapService;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Http\JsonResponse;
use JsonException;

/**
 * Returns application bootstrap data to API clients.
 */
readonly class AppBootstrapController
{
    /**
     * Creates the controller with the bootstrap data service.
     *
     * @param  AppBootstrapService  $bootstrap  Service that assembles client bootstrap data.
     */
    public function __construct(private AppBootstrapService $bootstrap)
    {
    }

    /**
     * Responds with the current locale, enabled modules, and translations.
     *
     * @return JsonResponse The bootstrap payload as JSON.
     * @throws FileNotFoundException
     * @throws JsonException
     */
    public function __invoke(): JsonResponse
    {
        return response()->json($this->bootstrap->get());
    }
}
