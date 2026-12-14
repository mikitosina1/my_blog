<?php

namespace App\Http\Resource;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transforms a user model into the public API representation.
 *
 * @mixin User
 */
class UserResource extends JsonResource
{
    /**
     * Converts the user model into its JSON-serializable fields.
     *
     * @param  Request  $request  The request currently being handled.
     * @return array<string, mixed> The user data exposed by the API.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'lastname' => $this->lastname,
            'date_of_birth' => $this->date_of_birth?->toDateString(),
            'email' => $this->email,
            'email_verified' => $this->hasVerifiedEmail(),
            'role' => $this->role?->title,
            'profile_photo' => $this->profilePhotoUrl(),
        ];
    }
}
