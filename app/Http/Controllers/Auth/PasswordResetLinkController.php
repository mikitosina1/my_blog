<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Displays the password reset link form and sends reset links.
 */
class PasswordResetLinkController extends Controller
{
    /**
     * Displays the form for requesting a password reset link.
     *
     * @return View The password reset link request page.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Validates the email and requests that a password reset link be sent.
     *
     * @param  Request  $request  The request containing the account email address.
     * @return RedirectResponse Redirects with the result of the reset-link request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email'],]);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $status = Password::sendResetLink($request->only('email'));

        return $status == Password::RESET_LINK_SENT ? back()->with(
            'status',
            __($status)
        ) : back()->withInput($request->only('email'))->withErrors(['email' => __($status)]);
    }
}
