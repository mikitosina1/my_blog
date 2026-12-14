<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Sends email verification notifications to authenticated users.
 */
class EmailVerificationNotificationController extends Controller
{
    /**
     * Sends a verification notification unless the user's email is already verified.
     *
     * @param  Request  $request  The current authenticated HTTP request.
     * @return RedirectResponse Redirects home for verified users or back with a status message.
     */
    public function store(
        Request $request
    ): RedirectResponse {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(RouteServiceProvider::HOME);
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');
    }
}
