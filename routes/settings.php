<?php

use App\Http\Controllers\Settings\PasswordController;
use App\Http\Controllers\Settings\ProfileController;
use App\Http\Controllers\Settings\TwoFactorAuthenticationController;
use App\Http\Controllers\Settings\AppearanceController;
use App\Http\Middleware\IsTwoStepFactorEnabled;
use Illuminate\Support\Facades\Route;

Route::post('settings/profile/update', [ProfileController::class, 'update'])
    ->middleware(['auth', 'verified'])
    ->name('profile.update');

Route::delete('settings/profile', [ProfileController::class, 'destroy'])
    ->middleware(['auth', 'verified'])
    ->name('profile.destroy');

Route::post('settings/profile/avatar', [ProfileController::class, 'post'])
    ->middleware(['auth', 'verified'])
    ->name('profile.post');

Route::get('settings/password', [PasswordController::class, 'edit'])
    ->middleware(['auth', 'verified', IsTwoStepFactorEnabled::class])
    ->name('user-password.edit');

Route::put('settings/password', [PasswordController::class, 'update'])
    ->middleware(['auth', 'verified', 'throttle:6,1'])
    ->name('user-password.update');

Route::get('settings/appearance', [AppearanceController::class, 'appearance'])
    ->middleware(['auth', 'verified', IsTwoStepFactorEnabled::class])
    ->name('appearance.edit');

Route::post('settings/deletePremiumSubscription', [ProfileController::class, 'deletePremiumSubscription'])
    ->middleware(['auth', 'verified', IsTwoStepFactorEnabled::class])
    ->name('deletePremiumSubscription');

Route::get('settings/two-factor', [TwoFactorAuthenticationController::class, 'show'])
    ->middleware(['auth', 'verified'])
    ->name('two-factor.show');

Route::get('settings/setup-two-factor', [TwoFactorAuthenticationController::class, 'setup'])
    ->middleware(['auth', 'verified'])
    ->name('two-factor.setup');

