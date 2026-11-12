<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\FirebaseIdentityTokenVerifier;
use App\Services\GoogleProfilePhotoStorage;
use App\Support\AvatarStorage;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class FirebaseGoogleSessionController extends Controller
{
    public function store(Request $request, FirebaseIdentityTokenVerifier $verifier, GoogleProfilePhotoStorage $photoStorage): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'id_token' => ['required', 'string', 'max:8192'],
        ]);

        try {
            $identity = $verifier->verify($validated['id_token']);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json(['message' => 'Google sign-in is temporarily unavailable. Please try again.'], 503);
        }

        if (! $identity) {
            return response()->json(['message' => 'Google could not verify this sign-in. Please try again.'], 422);
        }

        $googleAvatar = $photoStorage->store($identity['picture']);

        try {
            $user = DB::transaction(function () use ($identity, $googleAvatar): User {
                $user = User::withTrashed()
                    ->where('firebase_uid', $identity['uid'])
                    ->lockForUpdate()
                    ->first();

                if (! $user) {
                    $user = User::withTrashed()
                        ->where('email', $identity['email'])
                        ->lockForUpdate()
                        ->first();
                }

                if ($user?->trashed()) {
                    throw new AuthenticationException('This account is unavailable.');
                }

                if ($user?->isBanned()) {
                    throw new AuthenticationException('This Google account has been banned on FanHub+ and cannot sign in. Please contact support if you think this is a mistake.');
                }

                if ($user && $user->firebase_uid && ! hash_equals($user->firebase_uid, $identity['uid'])) {
                    throw new AuthenticationException('This email is linked to a different Google account.');
                }

                if ($user && $user->firebase_uid === $identity['uid']) {
                    $emailOwner = User::withTrashed()
                        ->where('email', $identity['email'])
                        ->whereKeyNot($user->getKey())
                        ->exists();

                    if ($emailOwner) {
                        throw new AuthenticationException('This Google email is already linked to another account.');
                    }

                    // A returning Google user may have changed their verified Google email.
                    $user->email = $identity['email'];
                }

                if (! $user) {
                    $user = new User;
                    $user->fill([
                        'name' => mb_substr($identity['name'], 0, 255),
                        'email' => $identity['email'],
                        'password' => null,
                        'avatar' => $googleAvatar,
                    ]);
                } elseif (! $user->avatar && $googleAvatar) {
                    // Keep any existing manually selected avatar intact.
                    $user->forceFill(['avatar' => $googleAvatar]);
                }

                $user->forceFill([
                    'firebase_uid' => $identity['uid'],
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ])->save();

                return $user;
            });
        } catch (AuthenticationException $exception) {
            if ($googleAvatar) {
                AvatarStorage::delete($googleAvatar);
            }

            return response()->json(['message' => $exception->getMessage()], 403);
        } catch (Throwable $exception) {
            if ($googleAvatar) {
                AvatarStorage::delete($googleAvatar);
            }

            throw $exception;
        }

        if ($googleAvatar && $user->avatar !== $googleAvatar) {
            AvatarStorage::delete($googleAvatar);
        }

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        $destination = $user->isAdmin()
            ? route('admin.dashboard.index', absolute: false)
            : route('dashboard', absolute: false);

        return redirect()->intended($destination);
    }
}
