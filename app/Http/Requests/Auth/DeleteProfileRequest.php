<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates the password required to delete the authenticated user's profile.
 */
class DeleteProfileRequest extends FormRequest
{
    /**
     * Allows the authenticated user to submit a profile deletion request.
     *
     * @return bool True because the route enforces authentication.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Returns the current-password validation rule.
     *
     * @return array<string, mixed> Validation rules keyed by input field.
     */
    public function rules(): array
    {
        return ['password' => ['required', 'current_password',],];
    }

    /**
     * Returns the validation error bag used for profile deletion errors.
     *
     * @return string The error bag name.
     */
    public function errorBag(): string
    {
        return 'userDeletion';
    }
}
