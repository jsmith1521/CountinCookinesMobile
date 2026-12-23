<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PremiumFeaturesController;
use App\Http\Middleware\IsUserPremiumSubscriber;

Route::post('premiumFeatures/createCheckoutSession', [PremiumFeaturesController::class, 'createCheckoutSession'])
    ->name('premiumFeatures/createCheckoutSession');

Route::post('premiumFeatures/updateUserPremiumStatus', [PremiumFeaturesController::class, 'updateUserPremiumStatus'])
    ->name('premiumFeatures/updateUserPremiumStatus');

Route::post('premiumFeatures/createLinkToken', [PremiumFeaturesController::class, 'createLinkToken'])
    ->middleware([IsUserPremiumSubscriber::class])
    ->name('premiumFeatures/createLinkToken');

Route::post('premiumFeatures/getPublicAccessToken', [PremiumFeaturesController::class, 'getPublicAccessToken'])
    ->middleware([IsUserPremiumSubscriber::class])
    ->name('premiumFeatures/getPublicAccessToken');

Route::post('premiumFeatures/getConnectedTokens', [PremiumFeaturesController::class, 'getConnectedTokens'])
    ->middleware([IsUserPremiumSubscriber::class])
    ->name('premiumFeatures/getConnectedTokens');

Route::post('premiumFeatures/getConnectedToken', [PremiumFeaturesController::class, 'getConnectedToken'])
    ->middleware([IsUserPremiumSubscriber::class])
    ->name('premiumFeatures/getConnectedToken');

Route::post('premiumFeatures/PremiumFeaturesDashboard/{institutionId}', [PremiumFeaturesController::class, 'getConnectedData'])
    ->middleware([IsUserPremiumSubscriber::class])
    ->name('premiumFeatures/getConnectedData');

Route::post('premiumFeatures/GenericGetData', [PremiumFeaturesController::class, 'GenericGetData'])
    ->middleware([IsUserPremiumSubscriber::class])
    ->name('premiumFeatures/GenericGetData');

Route::post('/premiumFeatures/GetUpdatedTransaction', [PremiumFeaturesController::class, 'getUpdatedTransaction'])
    ->middleware([IsUserPremiumSubscriber::class])
    ->name('premiumFeatures/GetUpdatedTransaction');

Route::post('/premiumFeatures/deleteConnection', [PremiumFeaturesController::class, 'deleteConnection'])
    ->middleware([IsUserPremiumSubscriber::class])
    ->name('premiumFeatures/deleteConnection');

Route::post('/premiumFeatures/createUpdateLinkToken', [PremiumFeaturesController::class, 'createUpdateLinkToken'])
    ->middleware([IsUserPremiumSubscriber::class])
    ->name('premiumFeatures/createUpdateLinkToken');

Route::get('premiumFeatures/plaidStream', [PremiumFeaturesController::class, 'plaidStream'])
    ->middleware([IsUserPremiumSubscriber::class])
    ->name('premiumFeatures/plaidStream');

Route::post('premiumFeatures/checkItemStatus', [PremiumFeaturesController::class, 'checkItemStatus'])
    ->middleware([IsUserPremiumSubscriber::class])
    ->name('premiumFeatures/checkItemStatus');