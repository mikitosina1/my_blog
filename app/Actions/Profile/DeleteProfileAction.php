<?php

namespace App\Actions\Profile;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

/**
 * Logs out a user and deletes their profile.
 */
class DeleteProfileAction
{
    /**
     * Logs out the current session and deletes the specified user.
     *
     * @param  User  $user  The user profile to delete.
     * @return void
     */
    public function execute(User $user): void
    {
        Auth::guard('web')->logout();

        $user->delete();
    }
}
