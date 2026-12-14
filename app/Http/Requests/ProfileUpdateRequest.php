<?php

namespace App\Http\Requests;

use App\Data\Profile\UpdateProfileData;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates profile changes submitted by the authenticated user.
 */
class ProfileUpdateRequest extends FormRequest
{
    /**
     * Returns the validation rules for profile fields.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string> Rules keyed by input field.
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'lastname' => ['nullable', 'string', 'max:250'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id)
            ],
            'date_of_birth' => ['nullable', 'date', 'before_or_equal:today'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ];
    }

    /**
     * Converts the validated request into the profile update data object.
     *
     * @return UpdateProfileData The validated profile data.
     */
    public function toData(): UpdateProfileData
    {
        return UpdateProfileData::fromRequest($this);
    }
}
