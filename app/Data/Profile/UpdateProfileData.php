<?php

namespace App\Data\Profile;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\UploadedFile;

/**
 * Holds the validated values used to update a user's profile.
 */
readonly class UpdateProfileData
{
    /**
     * Creates a profile update data object.
     *
     * @param  string  $name  The user's first name.
     * @param  string|null  $lastname  The user's last name, if provided.
     * @param  string  $email  The user's email address.
     * @param  string|null  $dateOfBirth  The user's date of birth, if provided.
     * @param  UploadedFile|null  $profilePhoto  The uploaded profile photo, if provided.
     */
    public function __construct(
        public string $name,
        public ?string $lastname,
        public string $email,
        public ?string $dateOfBirth,
        public ?UploadedFile $profilePhoto,
    ) {
    }

    /**
     * Creates profile update data from a validated request.
     *
     * @param  ProfileUpdateRequest  $request  The validated profile update request.
     *
     * @return self The profile update data.
     */
    public static function fromRequest(ProfileUpdateRequest $request): self
    {
        return new self(
            name: $request->validated('name'), lastname: $request->validated('lastname'),
            email: $request->validated('email'), dateOfBirth: $request->validated('date_of_birth'),
            profilePhoto: $request->file('profile_photo'),
        );
    }
}
