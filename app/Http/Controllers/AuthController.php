<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function oauthRedirectGithub()
    {
        Log::info('AuthController:oauthRedirectGithub:callFunction');
        return Socialite::driver('github')->redirect();
    }

    public function oauthGithubCallback()
    {
        Log::info('AuthController:oauthGithubCallback:callFunction');
        if(isset($_GET['error'])){
            return [$_GET['error'], $_GET['error_description']];
        }
        $githubUser = Socialite::driver('github')->stateless()->user();
        $user = User::updateOrCreate([
            'email' => $githubUser->getEmail(),
        ], [
            'active' => 1,
            'name' => $githubUser->getName() ?? $githubUser->getNickname(),
            'token' => $githubUser->token,
        ]);
        Auth::login($user);
        return redirect('dashboard');
    }

    public function oauthRedirectFacebook()
    {
        Log::info('AuthController:oauthRedirectFacebook:callFunction');
        return Socialite::driver('facebook')->redirect();
    }

    public function oauthFacebookCallback()
    {
        Log::info('AuthController:oauthFacebookCallback:callFunction');
        if (isset($_GET['error'])) {
            return [$_GET['error'], $_GET['error_description']];
        } 
        $facebookUser = Socialite::driver('facebook')->stateless()->user();
        $user = User::updateOrCreate([
            'email' => $facebookUser->getEmail(),
        ], [
            'active' => 1,
            'name' => $facebookUser->getName() ?? $facebookUser->getNickname(),
            'token' => $facebookUser->token,
        ]);
        Auth::login($user);
        return redirect('dashboard');
    }

    public function oauthRedirectGoolgle()
    {
        Log::info('AuthController:oauthRedirectGoolgle:callFunction');
        return Socialite::driver('google')->redirect();
    }

    public function oauthGoogleCallback()
    {
        Log::info('AuthController:oauthGoogleCallback:callFunction');
        if (isset($_GET['error'])) {
            return [$_GET['error'], $_GET['error_description']];
        }
        $googleUser = Socialite::driver('google')->stateless()->user();
        $user = User::updateOrCreate([
            'email' => $googleUser->getEmail(),
        ], [
            'active' => 1,
            'name' => $googleUser->getName() ?? $googleUser->getNickname(),
            'token' => $googleUser->token,
        ]);
        Auth::login($user);
        return redirect('dashboard');
    }

    public function destroy(Request $request)
    {
        $User = User::find($request->user()->id);
        $User->skip_two_factor_auth = 0;
        $User->save();
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($credentials)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out']);
    }
}