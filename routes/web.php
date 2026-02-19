<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeneficiaryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AidManagementController;
use App\Http\Middleware\EnsureAdmin;

Route::get('/', function () {
    return view('home');
})->name('home');

// Auth
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Beneficiaries (public)
Route::get('/register', [BeneficiaryController::class, 'create'])->name('beneficiaries.create');
Route::post('/register', [BeneficiaryController::class, 'store'])->name('beneficiaries.store');
Route::get('/inquiry', [BeneficiaryController::class, 'inquiryForm'])->name('beneficiaries.inquiry.form');
Route::post('/inquiry', [BeneficiaryController::class, 'inquiry'])->middleware('throttle:12,1')->name('beneficiaries.inquiry');

// Admin
Route::middleware(['auth', EnsureAdmin::class])->prefix('admin')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'home'])->name('admin.home');

    // Beneficiaries management
    Route::get('/beneficiaries', [AidManagementController::class, 'listBeneficiaries'])->name('admin.beneficiaries.index');
    Route::get('/beneficiaries/export', [AidManagementController::class, 'exportCsv'])->name('admin.beneficiaries.export');
    Route::post('/beneficiaries/{beneficiary}/status', [AidManagementController::class, 'updateStatus'])->name('admin.beneficiaries.updateStatus');

    // Aid management (types & distribution)
    Route::get('/aid', [AidManagementController::class, 'index'])->name('admin.aid.index');
    Route::post('/aid/types', [AidManagementController::class, 'storeAidType'])->name('admin.aid.types.store'); // NEW
    Route::get('/aid/{aidType}', [AidManagementController::class, 'show'])->name('admin.aid.show');
    Route::post('/aid/{aidType}/{beneficiary}/set-times', [AidManagementController::class, 'setTimes'])->name('admin.aid.setTimes');
    Route::post('/aid/{aidType}/{beneficiary}/increment', [AidManagementController::class, 'increment'])->name('admin.aid.increment');
    Route::post('/aid/{aidType}/bulk-increment', [AidManagementController::class, 'bulkIncrement'])->name('admin.aid.bulkIncrement'); // NEW
});
