<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Rules\StrictEmailAddress;
use App\Support\SiteNotifications;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Support\AvatarStorage;
use App\Support\MobileNumber;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', new StrictEmailAddress, 'max:255', 'unique:'.User::class],
            'phone' => ['required', 'string', 'max:25'],
            'security_question_1' => ['required', 'string', 'different:security_question_2', 'in:pet_name,favorite_teacher,first_school,childhood_friend,birth_city'],
            'security_answer_1' => ['required', 'string', 'max:255'],
            'security_question_2' => ['required', 'string', 'in:pet_name,favorite_teacher,first_school,childhood_friend,birth_city'],
            'security_answer_2' => ['required', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $phone = MobileNumber::normalize($request->phone);
        if (! $phone) throw ValidationException::withMessages(['phone' => 'Enter a valid 11-digit Pakistani mobile number, for example 03XXXXXXXXX.']);
        if (User::whereIn('phone', MobileNumber::variants($phone))->exists()) {
            throw ValidationException::withMessages(['phone' => 'This mobile number is already registered.']);
        }

        $avatarPath = $request->hasFile('avatar')
            ? AvatarStorage::store($request->file('avatar'))
            : null;

        if ($request->hasFile('avatar') && ! $avatarPath) {
            throw ValidationException::withMessages([
                'avatar' => 'The profile picture could not be saved. Please try again.',
            ]);
        }

        try {
            DB::transaction(function () use ($request, $phone, $avatarPath, &$user) {
                $user = new User;
                $user->fill([
                    'name' => $request->name,
                    'email' => $request->email,
                    'phone' => $phone,
                    'password' => Hash::make($request->password),
                    'avatar' => $avatarPath,
                ]);
                $user->forceFill([
                    'password_changed_at' => now(),
                    'email_verified_at' => now(),
                ])->save();

                foreach ([1, 2] as $index) {
                    $user->securityQuestions()->create([
                        'question_key' => $request->input("security_question_{$index}"),
                        'answer_hash' => Hash::make(Str::lower(trim($request->input("security_answer_{$index}")))),
                    ]);
                }
            });
        } catch (\Throwable $exception) {
            if ($avatarPath) {
                AvatarStorage::delete($avatarPath);
            }

            throw $exception;
        }

        // event(new Registered($user)); // skipped — email verification disabled

        SiteNotifications::notifyAdmins(
            'New FanHub+ member',
            $user->name.' created an account.',
            route('admin.users.show', $user),
            'user',
            (int) $user->id,
            [
                'actor_name' => $user->name,
                'actor_email' => $user->email,
                'actor_avatar' => $user->avatarUrl(),
                'heading' => 'New account registration',
            ],
        );

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
