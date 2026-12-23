<?php

namespace App\Http\Controllers\Settings;

use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Http\Requests\Settings\ProfileUpdateRequest;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request)
    {
        Log::info(
            'ProfileController:update:callFunction',
            [
                'post' => $request->all(),
            ]
        );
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
        $request->user()->weekly_bill_due_email_notification = $post['weekly_bill_due_email_notification'];
        $request->user()->monthly_create_new_budget_email_notification = $post['monthly_create_new_budget_email_notification'];
        $request->user()->save();
        $data = [
            'status' => 200,
            'user' => $request->user(),
            'message' => 'Profile updated successfully',
        ];
        return response()->json($data, 200);
    }

    /**
     * Update the user's profile picture.
     */
    public function post(Request $Request)
    {
        Log::info(
            'ProfileController:post:callFunction',
            [
                'post' => $Request->all(),
            ]
        );
        if ($Request->has('picture-uploader')) {
            $image = $Request->input('picture-uploader');
            DB::table('users')
                ->where('id', '=', $Request->user()->id)
                ->update(['profile_picture' => $image]);
            $data = [
                'status' => 200,
                'message' => 'Saved profile picture successfully',
                'filePath' => $image,
            ];
            return response()->json($data);
        }
        $data = [
            'status' => 404,
            'message' => 'No Avatar Found',
        ];
        return response()->json($data);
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

    /**
     * Summary of deletePremiumSubscription
     * Deletes the premium subscription for the authenticated user.
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function deletePremiumSubscription(Request $request)
    {
        try{
            $stripe = new \Stripe\StripeClient(config('app.stripe_secret'));
            $stripe->subscriptions->update
            (
                $request->user()->stripe_subscription_id,
                [
                    'cancel_at_period_end' => true
                ]
            );
            $data = [
                'status' => 200,
                'message' => 'Premium subscription deleted successfully',
            ];
            return response()->json($data, 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
