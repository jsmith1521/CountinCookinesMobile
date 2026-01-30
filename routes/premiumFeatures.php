<?php
use Inertia\Inertia;
use Laravel\Fortify\Features;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubmitController;

Route::match(['get', 'post'], 'premiumFeatures', function () {
    return Inertia::render('PremiumFeatures');
})->middleware(['auth', 'verified'])->name('premiumFeatures');