<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\FirebaseGoogleSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\SecurityPasswordRecoveryController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store'])->middleware('throttle:5,1');

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:10,1');
    Route::post('login/google', [FirebaseGoogleSessionController::class, 'store'])
        ->middleware('throttle:10,1')->name('login.google');

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::get('forgot-email', [SecurityPasswordRecoveryController::class, 'emailForm'])
        ->name('email.recovery.form');
    Route::post('forgot-email', [SecurityPasswordRecoveryController::class, 'startEmailRecovery'])
        ->middleware('throttle:5,1')->name('email.recovery.start');
    Route::get('forgot-email/recovered', [SecurityPasswordRecoveryController::class, 'recoveredEmail'])
        ->name('email.recovery.result');
    Route::get('forgot-mobile', [SecurityPasswordRecoveryController::class, 'phoneForm'])
        ->name('phone.recovery.form');
    Route::post('forgot-mobile', [SecurityPasswordRecoveryController::class, 'startPhoneRecovery'])
        ->middleware('throttle:5,1')->name('phone.recovery.start');
    Route::get('forgot-mobile/recovered', [SecurityPasswordRecoveryController::class, 'recoveredPhone'])
        ->name('phone.recovery.result');

    Route::post('forgot-password/security', [SecurityPasswordRecoveryController::class, 'lookup'])
        ->middleware('throttle:5,1')->name('password.security.lookup');
    Route::get('forgot-password/questions', [SecurityPasswordRecoveryController::class, 'questions'])
        ->name('password.security-questions');
    Route::post('forgot-password/questions', [SecurityPasswordRecoveryController::class, 'verify'])
        ->middleware('throttle:5,1')->name('password.security.verify');
    Route::get('forgot-password/new-password', [SecurityPasswordRecoveryController::class, 'resetForm'])
        ->name('password.recovery.reset');
    Route::post('forgot-password/new-password', [SecurityPasswordRecoveryController::class, 'update'])
        ->middleware('throttle:5,1')->name('password.recovery.update');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
