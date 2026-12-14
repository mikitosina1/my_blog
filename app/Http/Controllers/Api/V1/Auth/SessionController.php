<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resource\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Handles user authentication sessions.
 */
class SessionController extends Controller
{
    /**
     * Authenticates a user and starts a new session.
     *
     * @param  LoginRequest  $request  The validated login request.
     *
     * @return UserResource The authenticated user resource.
     */
    public function store(LoginRequest $request): UserResource
    {
        $request->authenticate();
        $request->session()->regenerate();
        $request->session()->put('role', $request->user()->role->title);

        return new UserResource($request->user());
    }

    /**
     * Logs out the current user and invalidates their session.
     *
     * @param  Request  $request  The current HTTP request.
     *
     * @return JsonResponse A JSON response confirming the logout.
     */
    public function destroy(Request $request): JsonResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Logged out.']);
    }
}
