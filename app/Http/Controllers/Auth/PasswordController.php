<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/**
 * Updates the password of the currently authenticated user.
 */
class PasswordController extends Controller
{
    /**
     * Validates the current password and saves the replacement password.
     *
     * @param  Request  $request  The request containing the current and new passwords.
     * @return RedirectResponse Redirects back with the update status.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag(
            'updatePassword',
            [
                'current_password' => ['required', 'current_password'],
                'password' => ['required', Password::defaults(), 'confirmed'],
            ]
        );

        $request->user()->update(['password' => Hash::make($validated['password']),]);

        return back()->with('status', 'password-updated');
    }
}
