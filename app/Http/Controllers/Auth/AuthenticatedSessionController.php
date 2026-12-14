<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/**
 * Starts and ends browser-based authentication sessions.
 */
class AuthenticatedSessionController extends Controller
{
    /**
     * Authenticates the submitted credentials and starts a session.
     *
     * @param  LoginRequest  $request  The validated login request.
     * @return RedirectResponse Redirects to the intended destination or home.
     *
     * @throws ValidationException
     */
    public function store(
        LoginRequest $request
    ): RedirectResponse {
        $request->authenticate();

        $request->session()->regenerate();

        /* @var User $user */
        $user = Auth::user();
        $request->session()->put('role', $user->role->title);

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    /**
     * Logs out the user and invalidates the current session.
     *
     * @param  Request  $request  The current HTTP request.
     * @return RedirectResponse Redirects to the home page after logout.
     *
     * @throws ValidationException
     */
    public function destroy(
        Request $request
    ): RedirectResponse {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
