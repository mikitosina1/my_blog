<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Displays the email verification prompt when the user's address is unverified.
 */
class EmailVerificationPromptController extends Controller
{
    /**
     * Redirects verified users or renders the verification prompt.
     *
     * @param  Request  $request  The current authenticated HTTP request.
     * @return RedirectResponse|View The destination response or verification prompt.
     */
    public function __invoke(
        Request $request
    ): RedirectResponse|View {
        return $request->user()->hasVerifiedEmail() ? redirect()->intended(RouteServiceProvider::HOME) : view(
            'auth.verify-email'
        );
    }
}
