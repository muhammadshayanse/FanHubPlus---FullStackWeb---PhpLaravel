<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use App\Models\User;
use App\Support\MobileNumber;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'identifier' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $identifier = trim((string) $this->input('identifier'));
        $email = filter_var($identifier, FILTER_VALIDATE_EMAIL) ? Str::lower($identifier) : null;
        $phone = $email ? null : MobileNumber::normalize($identifier);

        if (! $email && ! $phone) {
            RateLimiter::hit($this->throttleKey());
            throw ValidationException::withMessages(['identifier' => trans('auth.failed')]);
        }

        $matches = $email
            ? collect([User::where('email', $email)->first()])->filter()
            : User::whereIn('phone', MobileNumber::variants($phone))->limit(2)->get();
        $user = $matches->count() === 1 ? $matches->first() : null;

        if (! $user || ! Hash::check((string) $this->input('password'), $user->password) || $user->isBanned()) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'identifier' => trans('auth.failed'),
            ]);
        }

        Auth::login($user, $this->boolean('remember'));

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'identifier' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        $identifier = trim($this->string('identifier')->toString());
        $email = filter_var($identifier, FILTER_VALIDATE_EMAIL) ? Str::lower($identifier) : null;
        $normalized = $email ?: (MobileNumber::normalize($identifier) ?? Str::lower($identifier));

        return Str::transliterate($normalized.'|'.$this->ip());
    }
}
