<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\TwoFactorAuthenticationRequest;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Fortify\Features;

class TwoFactorAuthenticationController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword')
            ? [new Middleware('password.confirm', only: ['show'])]
            : [];
    }

    /**
     * Show the user's two-factor authentication settings page.
     */
    public function show(TwoFactorAuthenticationRequest $request): Response
    {
        $request->ensureStateIsValid();

        return Inertia::render('settings/TwoFactor', [
            'twoFactorEnabled' => $request->user()->hasEnabledTwoFactorAuthentication(),
            'requiresConfirmation' => Features::optionEnabled(Features::twoFactorAuthentication(), 'confirm'),
        ]);
    }

    /**
     * Show the setup two-factor authentication page.
     */
    public function setup(TwoFactorAuthenticationRequest $request): Response
    {
        $request->ensureStateIsValid();

        return Inertia::render('settings/SetupTwoFactor', [
            'twoFactorEnabled' => $request->user()->hasEnabledTwoFactorAuthentication(),
            'requiresConfirmation' => Features::optionEnabled(Features::twoFactorAuthentication(), 'confirm'),
        ]);
    }

    /**
     * Disable two-factor authentication for the user.
     */
    public function disable(TwoFactorAuthenticationRequest $request)
    {
        $User = User::find($request->user()->id);
        $User->skip_two_factor_auth = 0;
        $User->save();
        $data = [
            'message' => '2FA Disabled Successfully',
        ];
        return response()->json($data);
    }

    /**
     * Skip two-factor authentication setup for the user.
     */
    public function skip(TwoFactorAuthenticationRequest $request)
    {
        $User = User::find($request->user()->id);
        $User->skip_two_factor_auth = 1;
        $User->save();
        $data = [
            'message' => '2FA Setup Skipped Successfully',
        ];
        return response()->json($data);
        ;
    }
}
