<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Confirms a user's password before allowing access to protected actions.
 */
class ConfirmablePasswordController extends Controller
{
    /**
     * Displays the password confirmation form.
     *
     * @return View The password confirmation page.
     */
    public function show(): View
    {
        return view('auth.confirm-password');
    }

    /**
     * Validates the current password and records the confirmation time.
     *
     * @param  Request  $request  The request containing the current password.
     * @return RedirectResponse Redirects to the intended destination after confirmation.
     *
     * @throws ValidationException
     */
    public function store(
        Request $request
    ): RedirectResponse {
        if (! Auth::guard('web')->validate(['email' => $request->user()->email, 'password' => $request->password])) {
            throw ValidationException::withMessages(['password' => __('auth.incorrect_password')]);
        }

        $request->session()->put('auth.password_confirmed_at', time());

        return redirect()->intended(RouteServiceProvider::HOME);
    }
}
