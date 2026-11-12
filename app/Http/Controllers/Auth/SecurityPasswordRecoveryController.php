<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\MobileNumber;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SecurityPasswordRecoveryController extends Controller
{
    private const QUESTIONS = [
        'pet_name' => 'What was your first pet’s name?',
        'favorite_teacher' => 'What was your favorite teacher’s name?',
        'first_school' => 'What was the name of your first school?',
        'childhood_friend' => 'What was your childhood friend’s name?',
        'birth_city' => 'In which city were you born?',
    ];

    public function lookup(Request $request): RedirectResponse
    {
        $request->validate(['identifier' => ['required', 'string', 'max:255']]);
        $identifier = trim($request->string('identifier')->toString());
        $email = filter_var($identifier, FILTER_VALIDATE_EMAIL) ? Str::lower($identifier) : null;
        $phone = $email ? null : MobileNumber::normalize($identifier);
        if ($email) {
            $user = User::where('email', $email)->first();
        } elseif ($phone) {
            $matches = User::whereIn('phone', MobileNumber::variants($phone))->limit(2)->get();
            $user = $matches->count() === 1 ? $matches->first() : null;
        } else {
            $user = null;
        }

        if (! $user || $user->isBanned()) {
            throw ValidationException::withMessages(['identifier' => 'We could not find an account with those details.']);
        }

        $questions = $user->securityQuestions()->get();
        if ($questions->count() !== 2) {
            return redirect()->route('password.request')
                ->withInput(['email' => $user->email])
                ->with('legacy_email', true)
                ->with('status', 'This account does not have recovery questions yet. Use the email reset form below.');
        }

        $request->session()->regenerate();
        $request->session()->put('password_recovery', [
            'user_id' => $user->id,
            'purpose' => 'password',
            'expires_at' => now()->addMinutes(10)->timestamp,
            'attempts' => 0,
            'verified' => false,
        ]);

        return redirect()->route('password.security-questions');
    }

    public function emailForm(): View
    {
        return view('auth.forgot-email');
    }

    public function startEmailRecovery(Request $request): RedirectResponse
    {
        $request->validate(['phone' => ['required', 'string', 'max:25']]);
        $phone = MobileNumber::normalize(trim($request->phone));
        $matches = $phone ? User::whereIn('phone', MobileNumber::variants($phone))->limit(2)->get() : collect();
        $user = $matches->count() === 1 ? $matches->first() : null;

        if (! $user || $user->isBanned() || $user->securityQuestions()->count() !== 2) {
            throw ValidationException::withMessages(['phone' => 'We could not verify an account with that mobile number.']);
        }

        $request->session()->regenerate();
        $request->session()->put('password_recovery', [
            'user_id' => $user->id,
            'purpose' => 'email',
            'expires_at' => now()->addMinutes(10)->timestamp,
            'attempts' => 0,
            'verified' => false,
        ]);

        return redirect()->route('password.security-questions');
    }

    public function phoneForm(): View
    {
        return view('auth.forgot-mobile');
    }

    public function startPhoneRecovery(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email', 'max:255']]);
        $user = User::whereRaw('LOWER(email) = ?', [Str::lower(trim($request->email))])->first();

        if (! $user || $user->isBanned() || ! $user->phone || $user->securityQuestions()->count() !== 2) {
            throw ValidationException::withMessages(['email' => 'We could not verify an account with those details.']);
        }

        $request->session()->regenerate();
        $request->session()->put('password_recovery', [
            'user_id' => $user->id,
            'purpose' => 'phone',
            'expires_at' => now()->addMinutes(10)->timestamp,
            'attempts' => 0,
            'verified' => false,
        ]);

        return redirect()->route('password.security-questions');
    }

    public function recoveredEmail(Request $request): View|RedirectResponse
    {
        $state = $request->session()->get('password_recovery');
        $user = $this->recoveryUser($request);
        if (! $user || ! ($state['verified'] ?? false) || ($state['purpose'] ?? null) !== 'email') {
            return redirect()->route('email.recovery.form')->withErrors(['phone' => 'Please verify your recovery answers first.']);
        }

        $request->session()->forget('password_recovery');
        return view('auth.recovered-email', ['email' => $user->email]);
    }

    public function recoveredPhone(Request $request): View|RedirectResponse
    {
        $state = $request->session()->get('password_recovery');
        $user = $this->recoveryUser($request);
        if (! $user || ! ($state['verified'] ?? false) || ($state['purpose'] ?? null) !== 'phone') {
            return redirect()->route('phone.recovery.form')->withErrors(['email' => 'Please verify your recovery answers first.']);
        }

        $request->session()->forget('password_recovery');
        return view('auth.recovered-phone', ['phone' => $user->phone]);
    }

    public function questions(Request $request): View|RedirectResponse
    {
        $user = $this->recoveryUser($request);
        if (! $user) return redirect()->route('password.request')->withErrors(['identifier' => 'Please start password recovery again.']);

        $state = $request->session()->get('password_recovery');
        if ($state['verified']) {
            return redirect()->route(match ($state['purpose'] ?? 'password') {
                'email' => 'email.recovery.result',
                'phone' => 'phone.recovery.result',
                default => 'password.recovery.reset',
            });
        }

        $digits = preg_replace('/\D/', '', (string) $user->phone);
        $accountHint = strlen($digits) >= 4
            ? 'Mobile ending in '.substr($digits, -4)
            : 'Account email '.substr((string) $user->email, 0, 1).'•••@'.(explode('@', (string) $user->email)[1] ?? '•••');

        return view('auth.security-questions', [
            'accountHint' => $accountHint,
            'purpose' => $state['purpose'] ?? 'password',
            'questions' => $user->securityQuestions()->orderBy('question_key')->get()->map(fn ($item) => [
                'key' => $item->question_key,
                'label' => self::QUESTIONS[$item->question_key] ?? 'Recovery question',
            ]),
        ]);
    }

    public function verify(Request $request): RedirectResponse
    {
        $request->validate(['answer_1' => ['required', 'string', 'max:255'], 'answer_2' => ['required', 'string', 'max:255']]);
        $user = $this->recoveryUser($request);
        if (! $user) return redirect()->route('password.request')->withErrors(['identifier' => 'Recovery session expired. Please start again.']);

        // Use the same stable order as the form; answer_1 and answer_2 map to
        // this sequence, so relying on the database's implicit row order fails.
        $questions = $user->securityQuestions()->orderBy('question_key')->get();
        $questionRateKey = 'security-question-recovery:'.$user->id;
        if (RateLimiter::tooManyAttempts($questionRateKey, 5)) {
            $request->session()->forget('password_recovery');
            throw ValidationException::withMessages(['answer_1' => 'Too many recovery attempts. Please try again in 15 minutes.']);
        }
        $matches = $questions->count() === 2
            && Hash::check(Str::lower(trim($request->answer_1)), $questions[0]->answer_hash)
            && Hash::check(Str::lower(trim($request->answer_2)), $questions[1]->answer_hash);

        if (! $matches) {
            RateLimiter::hit($questionRateKey, 900);
            $state = $request->session()->get('password_recovery');
            $state['attempts']++;
            if ($state['attempts'] >= 5) {
                $request->session()->forget('password_recovery');
                return redirect()->route('password.request')->withErrors(['identifier' => 'Too many incorrect answers. Start recovery again later.']);
            }
            $request->session()->put('password_recovery', $state);
            throw ValidationException::withMessages(['answer_1' => 'Those answers did not match. Please try again.']);
        }

        RateLimiter::clear($questionRateKey);

        $state = $request->session()->get('password_recovery');
        $state['verified'] = true;
        $request->session()->put('password_recovery', $state);

        if (($state['purpose'] ?? 'password') === 'email') {
            return redirect()->route('email.recovery.result');
        }
        if (($state['purpose'] ?? 'password') === 'phone') {
            return redirect()->route('phone.recovery.result');
        }

        return redirect()->route('password.recovery.reset');
    }

    public function resetForm(Request $request): View|RedirectResponse
    {
        if (! $this->recoveryUser($request)
            || ! data_get($request->session()->get('password_recovery'), 'verified')
            || data_get($request->session()->get('password_recovery'), 'purpose', 'password') !== 'password') {
            return redirect()->route('password.request')->withErrors(['identifier' => 'Please verify your recovery answers first.']);
        }
        return view('auth.security-reset-password');
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate(['password' => ['required', 'confirmed', Rules\Password::defaults()]]);
        $user = $this->recoveryUser($request);
        if (! $user
            || ! data_get($request->session()->get('password_recovery'), 'verified')
            || data_get($request->session()->get('password_recovery'), 'purpose', 'password') !== 'password') {
            return redirect()->route('password.request')->withErrors(['identifier' => 'Recovery session expired. Please start again.']);
        }

        $user->forceFill([
            'password' => Hash::make($request->password),
            'password_changed_at' => now(),
            'remember_token' => Str::random(60),
        ])->save();
        event(new PasswordReset($user));
        $request->session()->forget('password_recovery');

        return redirect()->route('login')->with('status', 'Your password has been updated. You can now sign in.');
    }

    private function recoveryUser(Request $request): ?User
    {
        $state = $request->session()->get('password_recovery');
        if (! is_array($state) || (int) ($state['expires_at'] ?? 0) < now()->timestamp) {
            $request->session()->forget('password_recovery');
            return null;
        }
        return User::find($state['user_id'] ?? 0);
    }
}
