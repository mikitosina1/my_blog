<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Actions\Profile\UpdateProfileAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use App\Http\Resource\UserResource;

/**
 * Handles authenticated user profile updates.
 */
class ProfileController extends Controller
{
    /**
     * Updates the authenticated user's profile.
     *
     * @param  ProfileUpdateRequest  $request  The validated profile update request.
     * @param  UpdateProfileAction  $action  The action that applies the profile changes.
     *
     * @return UserResource The updated user resource.
     */
    public function update(ProfileUpdateRequest $request, UpdateProfileAction $action): UserResource
    {
        $user = $request->user();
        $action->execute($user, $request->toData());

        return new UserResource($user->refresh());
    }
}
