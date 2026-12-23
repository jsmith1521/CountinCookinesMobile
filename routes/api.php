<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PremiumFeaturesController;
use App\Http\Controllers\SendEmailsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GetUserInfoController;
use App\Http\Controllers\SubmitController;
use App\Http\Middleware\IsTwoStepFactorEnabled;
use App\Http\Middleware\IsUserPremiumSubscriber;
use App\Http\Controllers\Settings\TwoFactorAuthenticationController;
use Laravel\Socialite\Socialite;
use Illuminate\Http\Request;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['verified', 'auth:sanctum'])->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::delete('deleteRow', [SubmitController::class, 'deleteRow'])
        ->name('deleteRow');

    Route::post('saveProfileImage', [SubmitController::class, 'saveProfileImage'])
        ->name('saveProfileImage');

    Route::post('deleteProfileImage', [SubmitController::class, 'deleteProfileImage'])
        ->name('deleteProfileImage');

    Route::post('saveIncomeInfo', [SubmitController::class, 'saveIncomeInfo'])
        ->name('saveIncomeInfo');

    Route::post('saveOutgoingInfo', [SubmitController::class, 'saveOutgoingInfo'])
        ->name('saveOutgoingInfo');

    Route::post('saveEditIncomeInfo', [SubmitController::class, 'saveEditIncomeInfo'])
        ->name('saveEditIncomeInfo');

    Route::post('saveEditOutgoingInfo', [SubmitController::class, 'saveEditOutgoingInfo'])
        ->name('saveEditOutgoingInfo');

    Route::post('importCsv', [SubmitController::class, 'importCsv'])
        ->name('importCsv');

    Route::get('getAvailableBudgetDates', [GetUserInfoController::class, 'getAvailableBudgetDates'])
        ->name('getAvailableBudgetDates');

    Route::get('getUserInfoPieIncoming', [GetUserInfoController::class, 'getUserInfoPieIncoming'])
        ->name('getUserInfoPieIncoming');

    Route::get('getUserInfoPieOutgoing', [GetUserInfoController::class, 'getUserInfoPieOutgoing'])
        ->name('getUserInfoPieOutgoing');

    Route::get('getUserInfoBarIncomingOutgoing', [GetUserInfoController::class, 'getUserInfoBarIncomingOutgoing'])
        ->name('getUserInfoBarIncomingOutgoing');

    Route::get('getUserInfoAreaIncomingOutgoing', [GetUserInfoController::class, 'getUserInfoAreaIncomingOutgoing'])
        ->name('getUserInfoAreaIncomingOutgoing');

    Route::get('getUserBillsDueThisWeek', [GetUserInfoController::class, 'getUserBillsDueThisWeek'])
        ->name('getUserBillsDueThisWeek');

    Route::get('getUserMonthlyDetailsIncoming', [GetUserInfoController::class, 'getUserMonthlyDetailsIncoming'])
        ->name('getUserMonthlyDetailsIncoming');

    Route::get('getUserMonthlyDetailsOutgoing', [GetUserInfoController::class, 'getUserMonthlyDetailsOutgoing'])
        ->name('getUserMonthlyDetailsOutgoing');

    Route::post('frontendLogging', [GetUserInfoController::class, 'frontendLogging'])
        ->name('frontendLogging');

    Route::post('createExportBudgetCSV', [SendEmailsController::class, 'createExportBudgetCSV'])
        ->name('createExportBudgetCSV');

    Route::post('sendEmailFromApp', [SendEmailsController::class, 'sendEmailFromApp'])
        ->name('sendEmailFromApp');

    Route::get('downloadExport/{filename}', [SendEmailsController::class, 'downloadExport'])
        ->name('downloadExport');

    Route::delete('user/custom-disable-2fa', [TwoFactorAuthenticationController::class, 'disable'])
        ->name('user.custom-disable-2fa');

    Route::post('user/custom-skip-2fa', [TwoFactorAuthenticationController::class, 'skip'])
        ->name('user.custom-skip-2fa');

    require __DIR__ . '/settings.php';
    require __DIR__ . '/premiumFeatures.php';
});

Route::get('auth/github', [AuthController::class, 'oauthRedirectGithub'])->name('auth.github');
Route::get('auth/github/callback', [AuthController::class, 'oauthGithubCallback'])->name('auth.github.callback');

Route::get('auth/facebook', [AuthController::class, 'oauthRedirectFacebook'])->name('auth.facebook');
Route::get('auth/facebook/callback', [AuthController::class, 'oauthFacebookCallback'])->name('auth.facebook.callback');

Route::get('auth/google', [AuthController::class, 'oauthRedirectGoolgle'])->name('auth.google');
Route::get('auth/google/callback', [AuthController::class, 'oauthGoogleCallback'])->name('auth.google.callback');

Route::post('premiumFeatures/handleStripeWebhook', [PremiumFeaturesController::class, 'handleStripeWebhook'])
    ->name('premiumFeatures/handleStripeWebhook');

Route::post('premiumFeatures/handlePlaidWebhooks', [PremiumFeaturesController::class, 'handlePlaidWebhooks'])
    ->name('premiumFeatures/handlePlaidWebhooks');

Route::post('sendEmailFromWebsite', [SendEmailsController::class, 'sendEmailFromWebsite'])
    ->name('sendEmailFromWebsite');