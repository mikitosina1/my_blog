<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Validates and authenticates a user's login credentials.
 */
class LoginRequest extends FormRequest
{
    /**
     * Determines whether the request may be processed.
     *
     * @return bool True; authentication is performed by the request's authenticate method.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Returns the validation rules for login credentials.
     *
     * @return array<string, Rule|array|string> Validation rules keyed by input field.
     */
    public function rules(): array
    {
        return ['email' => ['required', 'string', 'email'], 'password' => ['required', 'string'],];
    }

    /**
     * Authenticates the submitted credentials and records the user's IP address.
     *
     * @return void
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        if (!Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages(['email' => trans('auth.failed'),]);
        }

        /* @var $user User */
        $user = Auth::user();
        $user->update(['ip_address' => $this->ip()]);

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Rejects login attempts when the request has exceeded its rate limit.
     *
     * @return void
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey(), 3)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans(
                'auth.throttle',
                ['seconds' => $seconds, 'minutes' => ceil($seconds / 60),]
            ),
        ]);
    }

    /**
     * Builds a normalized rate-limit key from the email and IP address.
     *
     * @return string The key used by the login rate limiter.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
