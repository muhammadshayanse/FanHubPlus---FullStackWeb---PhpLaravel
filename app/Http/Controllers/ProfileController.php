<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Rules\StrictEmailAddress;
use App\Support\MobileNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Database\QueryException;
use App\Support\AvatarStorage;
use App\Support\DeleteUserAccountData;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $questions = [
            'pet_name' => 'What was your first pet’s name?',
            'favorite_teacher' => 'What was your favorite teacher’s name?',
            'first_school' => 'What was the name of your first school?',
            'childhood_friend' => 'What was your childhood friend’s name?',
            'birth_city' => 'In which city were you born?',
        ];

        $savedQuestions = $request->user()->securityQuestions()->orderBy('question_key')->pluck('question_key')->all();

        return view('profile.edit', [
            'user' => $request->user(),
            'securityQuestionOptions' => $questions,
            'savedSecurityQuestions' => $savedQuestions,
            'hasRecoveryQuestions' => count($savedQuestions) === 2,
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->safe()->except('avatar');
        $phoneInput = trim((string) ($data['phone'] ?? ''));
        $phone = $phoneInput === '' ? null : MobileNumber::normalize($phoneInput);

        if ($phoneInput !== '' && ! $phone) {
            return back()->withErrors([
                'phone' => 'Enter a valid 11-digit Pakistani mobile number, for example 03XXXXXXXXX.',
            ])->withInput();
        }

        if ($phone !== $user->phone && $user->securityQuestions()->count() !== 2) {
            return back()->withErrors([
                'phone' => 'Save two recovery questions before adding or changing your mobile number.',
            ])->withInput();
        }

        if ($phone && $user->newQuery()->whereIn('phone', MobileNumber::variants($phone))
            ->where($user->getKeyName(), '<>', $user->getKey())->exists()) {
            return back()->withErrors([
                'phone' => 'This mobile number is already linked to another account.',
            ])->withInput();
        }

        $data['phone'] = $phone;
        $previousAvatar = $user->avatar;
        $newAvatar = null;
        $avatarUpload = $request->file('avatar');

        if ($avatarUpload instanceof UploadedFile && ! $avatarUpload->isValid()) {
            return back()->withErrors(['avatar' => 'The profile picture upload failed. Please choose the image again.'])->withInput();
        }

        if ($request->hasFile('avatar')) {
            $newAvatar = AvatarStorage::store($avatarUpload);

            if (! $newAvatar || ! AvatarStorage::exists($newAvatar)) {
                if ($newAvatar) {
                    AvatarStorage::delete($newAvatar);
                }

                return back()->withErrors(['avatar' => 'The profile picture could not be saved. Please try again.'])->withInput();
            }

            $data['avatar'] = $newAvatar;
        }

        $user->fill($data);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        try {
            $saved = $user->save();
        } catch (QueryException $exception) {
            if ($newAvatar) {
                AvatarStorage::delete($newAvatar);
            }

            report($exception);

            if (($exception->errorInfo[1] ?? null) === 1062 && $user->isDirty('phone')) {
                return back()->withErrors(['phone' => 'This mobile number is already linked to another account.'])->withInput();
            }

            return back()->withErrors(['profile' => 'Your profile could not be saved. Please try again.'])->withInput();
        } catch (\Throwable $exception) {
            if ($newAvatar) {
                AvatarStorage::delete($newAvatar);
            }

            report($exception);

            return back()->withErrors(['avatar' => 'Your profile could not be saved. Please try again.'])->withInput();
        }

        if (! $saved || ($newAvatar && $user->fresh()->avatar !== $newAvatar)) {
            if ($newAvatar) {
                AvatarStorage::delete($newAvatar);
            }

            return back()->withErrors(['avatar' => 'Your profile picture could not be saved. Please try again.'])->withInput();
        }

        if ($newAvatar && $previousAvatar && $previousAvatar !== $newAvatar) {
            AvatarStorage::delete($previousAvatar);
        }

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    public function destroyAvatar(Request $request): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        $avatar = $user->avatar;

        try {
            if ($avatar) {
                $user->forceFill(['avatar' => null]);

                if (! $user->save()) {
                    throw new \RuntimeException('The profile picture path could not be cleared.');
                }

                if (AvatarStorage::exists($avatar) && ! AvatarStorage::delete($avatar)) {
                    $user->forceFill(['avatar' => $avatar])->save();

                    throw new \RuntimeException('The profile picture file could not be deleted.');
                }
            }
        } catch (\Throwable $exception) {
            report($exception);

            $user->refresh();

            // Restore the database path if the file is still present after a failed delete.
            if ($avatar && $user->avatar === null && AvatarStorage::exists($avatar)) {
                try {
                    $user->forceFill(['avatar' => $avatar])->save();
                } catch (\Throwable $restoreException) {
                    report($restoreException);
                }
            }

            if ($request->expectsJson()) {
                return response()->json(['message' => 'The profile picture could not be removed. Please try again.'], 500);
            }

            return Redirect::route('profile.edit')->withErrors(['avatar' => 'The profile picture could not be removed. Please try again.']);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Your profile picture was removed.',
                'avatar_url' => $user->defaultAvatarUrl(),
            ]);
        }

        return Redirect::route('profile.edit')->with('status', 'avatar-deleted');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validateWithBag('userDeletion', [
            'account_email' => ['required', 'string', new StrictEmailAddress, 'max:255'],
            'account_phone' => $user->phone ? ['required', 'string', 'max:25'] : ['nullable', 'string', 'max:25'],
            'account_password' => ['required', 'current_password'],
        ], [
            'account_password.current_password' => 'Your current password is incorrect.',
        ]);

        if (strcasecmp(trim($validated['account_email']), (string) $user->email) !== 0) {
            return back()->withErrors([
                'account_email' => 'Enter the email address linked to your signed-in account.',
            ], 'userDeletion');
        }

        if ($user->phone) {
            $inputPhone = MobileNumber::normalize($validated['account_phone']);
            $savedPhone = MobileNumber::normalize((string) $user->phone);
            if (! $inputPhone || ! $savedPhone || $inputPhone !== $savedPhone) {
                return back()->withErrors([
                    'account_phone' => 'Enter the mobile number linked to your signed-in account.',
                ], 'userDeletion');
            }
        }

        if ($user->isAdmin()) {
            return back()->withErrors([
                'account' => 'Administrator accounts cannot be deleted from profile settings. Ask another administrator to review this account.',
            ], 'userDeletion');
        }

        $avatar = $user->avatar;
        $avatarContents = null;
        $avatarDeleted = false;

        try {
            $avatarContents = AvatarStorage::contents($avatar);

            DB::transaction(function () use ($user, $avatar, &$avatarDeleted): void {
                if ($avatar && AvatarStorage::exists($avatar)) {
                    $deleted = AvatarStorage::delete($avatar);
                    $avatarDeleted = ! AvatarStorage::exists($avatar);

                    if (! $deleted && ! $avatarDeleted) {
                        throw new \RuntimeException('The uploaded profile picture could not be deleted.');
                    }
                }

                app(DeleteUserAccountData::class)->delete($user);
            });
        } catch (\Throwable $exception) {
            report($exception);

            if ($avatarDeleted && $avatarContents !== null && ! AvatarStorage::exists($avatar)) {
                if (! AvatarStorage::restore($avatar, $avatarContents)) {
                    report(new \RuntimeException('The profile picture could not be restored after account deletion failed.'));
                }
            }

            return back()->withErrors([
                'account' => 'We could not delete your account right now. Your account is still active; please try again.',
            ], 'userDeletion');
        }

        // Laravel rotates a remembered user's token during logout by saving
        // the model. The row has already been hard-deleted, so clear the
        // in-memory token first to prevent logout from inserting it again.
        $user->setRememberToken(null);
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to(route('login', absolute: false))->with('status', 'Your FanHub+ account has been permanently deleted. Your public comments, contact requests, and notifications remain with your identity anonymized as Unavailable.');
    }
}
