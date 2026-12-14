<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resource\UserResource;
use Illuminate\Http\Request;

/**
 * Returns the currently authenticated user's API resource.
 */
class CurrentUserController extends Controller
{
    /**
     * Builds a resource for the user associated with the current request.
     *
     * @param  Request  $request  The current authenticated HTTP request.
     * @return UserResource The authenticated user's resource.
     */
    public function __invoke(Request $request): UserResource
    {
        return new UserResource($request->user());
    }
}
