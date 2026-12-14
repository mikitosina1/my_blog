<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resource\UserResource;
use App\Services\StoreUserRequest;
use App\Services\UserService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

/**
 * Handles account registration.
 */
class RegistrationController extends Controller
{
    /**
     * Registers and signs in a new user.
     *
     * @param  StoreUserRequest  $request  The validated registration request.
     * @param  UserService  $userService  The service used to create the user.
     *
     * @return JsonResponse The created user's resource with HTTP status 201.
     */
    public function store(StoreUserRequest $request, UserService $userService): JsonResponse
    {
        $user = $userService->createFromRequest($request);
        event(new Registered($user));
        Auth::login($user);
        $request->session()->regenerate();

        return new UserResource($user)->response()->setStatusCode(201);
    }
}
