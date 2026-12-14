<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Str;

/**
 * Creates users from validated registration data.
 */
class UserService
{
    /**
     * Creates a user after registration data has been validated.
     *
     * @param  StoreUserRequest  $request  The validated user registration request.
     * @return User The newly created user model.
     */
    public function createFromRequest(
        StoreUserRequest $request
    ): User {
        $photo = $this->handleProfilePhoto($request);
        $data = $this->prepareUserData($request->validated(), $photo);

        return User::create($data);
    }

    /**
     * Stores the uploaded profile photo or returns the default photo filename.
     *
     * @param  StoreUserRequest  $request  The request containing an optional profile photo.
     * @return string The stored filename or the default image filename.
     */
    private function handleProfilePhoto(
        StoreUserRequest $request
    ): string {
        if ($request->hasFile('profile_photo')) {
            $photo = $request->file('profile_photo');
            $filename = Str::random(40).'.'.$photo->getClientOriginalExtension();
            $photo->storeAs('profile_photos', $filename, 'public');

            return $filename;
        }

        return 'defUser.jpg';
    }

    /**
     * Builds the user attributes and hashes the password before persistence.
     *
     * @param  array<string, mixed>  $validatedData  The validated registration data.
     * @param  string  $photo  The profile photo filename.
     * @return array<string, mixed> Attributes used to create the user model.
     */
    private function prepareUserData(
        array $validatedData,
        string $photo
    ): array {
        return [
            'name' => $validatedData['name'],
            'lastname' => $validatedData['lastname'] ?? '',
            'date_of_birth' => $validatedData['date_of_birth'] ?? null,
            'email' => $validatedData['email'],
            'email_verified_at' => null,
            'password' => bcrypt($validatedData['password']),
            'profile_photo' => $photo,
            'bio' => $validatedData['bio'] ?? '',
            'ip_address' => request()->ip(),
        ];
    }
}
