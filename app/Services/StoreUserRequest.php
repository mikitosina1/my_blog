<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules;

/**
 * Validates data submitted during user registration.
 */
class StoreUserRequest extends FormRequest
{
    /**
     * Determines whether the user is authorized to submit a registration request.
     *
     * @return bool Always true; access checks are handled outside this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Returns the validation rules for registration fields, including the password and profile photo.
     *
     * @return array<string, ValidationRule|array|string> Validation rules keyed by field name.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:250|min:3',
            'lastname' => 'nullable|string|max:250',
            'date_of_birth' => ['nullable', 'date', 'before_or_equal:today'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'bio' => 'nullable|string|max:500',
        ];
    }
}
