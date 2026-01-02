<?php

use Inertia\Inertia;
use Laravel\Fortify\Features;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubmitController;
use App\Http\Controllers\GetUserInfoController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::match(['get', 'post'], 'editBudget', function () {
    return Inertia::render('EditBudget');
})->middleware(['auth', 'verified'])->name('editBudget');

Route::match(['get', 'post'], 'newbudgetincoming', function () {
    return Inertia::render('NewBudgetIncoming');
})->middleware(['auth', 'verified'])->name('newbudgetincoming');

Route::match(['get', 'post'], 'newbudgetoutgoing', function () {
    return Inertia::render('NewBudgetOutgoing');
})->middleware(['auth', 'verified'])->name('newbudgetoutgoing');

Route::match(['get', 'post'], 'importBudget', function () {
    return Inertia::render('ImportBudget');
})->middleware(['auth', 'verified'])->name('importBudget');

Route::match(['get', 'post'], 'exportBudget', function () {
    return Inertia::render('ExportBudget');
})->middleware(['auth', 'verified'])->name('exportBudget');

Route::match(['get', 'post'], 'premiumFeatures', function () {
    return Inertia::render('PremiumFeatures');
})->middleware(['auth', 'verified'])->name('premiumFeatures');

Route::match(['get', 'post'], 'exportBudgetProcessing', function () {
    return Inertia::render('ExportBudgetProcessing');
})->middleware(['auth', 'verified'])->name('exportBudgetProcessing');

Route::match(['get', 'post'], 'importBudgetProcessing', function () {
    return Inertia::render('ImportBudgetProcessing');
})->middleware(['auth', 'verified'])->name('importBudgetProcessing');

Route::delete('deleteRow', [SubmitController::class, 'deleteRow'])
    ->middleware(middleware: ['auth', 'verified'])
    ->name('deleteRow');

Route::post('saveProfileImage', [SubmitController::class, 'saveProfileImage'])
    ->middleware(middleware: ['auth', 'verified'])
    ->name('saveProfileImage');

Route::post('deleteProfileImage', [SubmitController::class, 'deleteProfileImage'])
    ->middleware(middleware: ['auth', 'verified'])
    ->name('deleteProfileImage');

Route::post('saveIncomeInfo', [SubmitController::class, 'saveIncomeInfo'])
    ->middleware(middleware: ['auth', 'verified'])
    ->name('saveIncomeInfo');

Route::post('saveOutgoingInfo', [SubmitController::class, 'saveOutgoingInfo'])
    ->middleware(middleware: ['auth', 'verified'])
    ->name('saveOutgoingInfo');

Route::post('saveEditIncomeInfo', [SubmitController::class, 'saveEditIncomeInfo'])
    ->middleware(middleware: ['auth', 'verified'])
    ->name('saveEditIncomeInfo');

Route::post('saveEditOutgoingInfo', [SubmitController::class, 'saveEditOutgoingInfo'])
    ->middleware(middleware: ['auth', 'verified'])
    ->name('saveEditOutgoingInfo');

Route::post('importCsv', [SubmitController::class, 'importCsv'])
    ->middleware(middleware: ['auth', 'verified'])
    ->name('importCsv');

Route::get('getAvailableBudgetDates', [GetUserInfoController::class, 'getAvailableBudgetDates'])
    ->middleware(['auth', 'verified'])
    ->name('getAvailableBudgetDates');

Route::get('getUserInfoDonutIncoming', [GetUserInfoController::class, 'getUserInfoDonutIncoming'])
    ->middleware(['auth', 'verified'])
    ->name('getUserInfoDonutIncoming');

Route::get('getUserInfoDonutOutgoing', [GetUserInfoController::class, 'getUserInfoDonutOutgoing'])
    ->middleware(['auth', 'verified'])
    ->name('getUserInfoDonutOutgoing');

Route::get('getUserInfoBarIncomingOutgoing', [GetUserInfoController::class, 'getUserInfoBarIncomingOutgoing'])
    ->middleware(['auth', 'verified'])
    ->name('getUserInfoBarIncomingOutgoing');

Route::get('getUserInfoLineIncomingOutgoing', [GetUserInfoController::class, 'getUserInfoLineIncomingOutgoing'])
    ->middleware(['auth', 'verified'])
    ->name('getUserInfoLineIncomingOutgoing');

Route::get('getUserBillsDueThisWeek', [GetUserInfoController::class, 'getUserBillsDueThisWeek'])
    ->middleware(middleware: ['auth', 'verified'])
    ->name('getUserBillsDueThisWeek');

Route::get('getUserMonthlyDetailsIncoming', [GetUserInfoController::class, 'getUserMonthlyDetailsIncoming'])
    ->middleware(middleware: ['auth', 'verified'])
    ->name('getUserMonthlyDetailsIncoming');

Route::get('getUserMonthlyDetailsOutgoing', [GetUserInfoController::class, 'getUserMonthlyDetailsOutgoing'])
    ->middleware(middleware: ['auth', 'verified'])
    ->name('getUserMonthlyDetailsOutgoing');

Route::post('createExportBudgetCSV', [GetUserInfoController::class, 'createExportBudgetCSV'])
    ->middleware(middleware: ['auth', 'verified'])
    ->name('createExportBudgetCSV');

Route::get('downloadExport/{filename}', [GetUserInfoController::class, 'downloadExport'])
    ->middleware(middleware: ['auth', 'verified'])
    ->name('downloadExport');

require __DIR__ . '/settings.php';
