<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Support\AvatarStorage;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('admin.profile.edit', ['user' => $request->user()]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->safe()->except('avatar');
        $previousAvatar = $user->avatar;
        $newAvatar = null;

        if ($request->hasFile('avatar')) {
            $newAvatar = AvatarStorage::store($request->file('avatar'));

            if (! $newAvatar || ! AvatarStorage::exists($newAvatar)) {
                if ($newAvatar) {
                    AvatarStorage::delete($newAvatar);
                }

                return redirect()->route('admin.profile.index')->withErrors(['avatar' => 'The profile picture could not be saved. Please try again.']);
            }

            $data['avatar'] = $newAvatar;
        }

        $user->fill($data);
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }
        try {
            $saved = $user->save();
        } catch (\Throwable $exception) {
            if ($newAvatar) {
                AvatarStorage::delete($newAvatar);
            }

            throw $exception;
        }

        if (! $saved || ($newAvatar && $user->fresh()->avatar !== $newAvatar)) {
            if ($newAvatar) {
                AvatarStorage::delete($newAvatar);
            }

            return redirect()->route('admin.profile.index')->withErrors(['avatar' => 'The profile picture could not be saved. Please try again.']);
        }

        if ($newAvatar && $previousAvatar && $previousAvatar !== $newAvatar) {
            AvatarStorage::delete($previousAvatar);
        }

        return redirect()->route('admin.profile.index')->with('success', 'Profile details updated.');
    }

    public function destroyAvatar(Request $request): RedirectResponse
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

            if ($avatar && $user->avatar === null && AvatarStorage::exists($avatar)) {
                try {
                    $user->forceFill(['avatar' => $avatar])->save();
                } catch (\Throwable $restoreException) {
                    report($restoreException);
                }
            }

            return redirect()->route('admin.profile.index')->withErrors([
                'avatar' => 'The profile picture could not be removed. Please try again.',
            ]);
        }

        return redirect()->route('admin.profile.index')->with('success', 'Profile picture removed.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', Password::min(8)],
            'password_confirmation' => ['required', 'string', 'same:password'],
        ], [
            'current_password.current_password' => 'The current password is incorrect.',
            'password_confirmation.same' => 'The new passwords do not match.',
        ]);

        $request->user()->forceFill([
            'password' => Hash::make($data['password']),
            'password_changed_at' => now(),
        ])->save();

        return redirect()->route('admin.profile.index')->with('success', 'Password updated.');
    }
}
