<?php

namespace App\Http\Controllers\Settings;

use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Http\Requests\Settings\ProfileUpdateRequest;

class ProfileController extends Controller
{
    /**
     * Show the user's profile settings page.
     */
    public function edit(Request $request): Response
    {
        return Inertia::render('settings/Profile', [
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => $request->session()->get('status'),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }
        $post = $request->all();
        $request->user()->name = $post['name'];
        $request->user()->address1 = $post['address1'];
        $request->user()->address2 = $post['address2'];
        $request->user()->city = $post['city'];
        $request->user()->state = $post['state'];
        $request->user()->zip = $post['zip'];
        $request->user()->email = $post['email'];
        $request->user()->timezone = $post['timezone'];
        if ($request->has('weekly_bill_due_email_notification')) {
            $request->user()->weekly_bill_due_email_notification = 1;
        } else {
            $request->user()->weekly_bill_due_email_notification = 0;
        }

        if ($request->has('monthly_create_new_budget_email_notification')) {
            $request->user()->monthly_create_new_budget_email_notification = 1;
        } else {
            $request->user()->monthly_create_new_budget_email_notification = 0;
        }
        $request->user()->save();
        return to_route('profile.edit')->with('message', 'Profile updated successfully');
    }

    /**
     * Update the user's profile information.
     */
    public function post(Request $Request)
    {
        if ($Request->hasFile('picture-uploader')) {
            $image = $Request->file('picture-uploader');
            $fileName = time() . '.' . $image->getClientOriginalExtension();
            $uploads_dir = 'profilepictures/';
            $Request->file('picture-uploader')->storeAs($uploads_dir, $fileName, 'azure');
            DB::table('users')
                ->where('id', '=', $Request->user()->id)
                ->update(['profile_picture' => $fileName]);
            $data = [
                'status' => 200,
                'message' => 'Saved profile picture successfully',
                'filePath' => $fileName,
            ];
            return to_route('profile.edit')
                ->with('profile_picture', $data['filePath'])
                ->with('message', $data['message']);

        }
        return to_route('profile.edit')->with('message', 'file not found or sent')->with('status', '404');
    }

    /**
     * Delete the user's profile.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
