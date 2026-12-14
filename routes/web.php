<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::post('/inquiries', [LandingController::class, 'storeInquiry'])
    ->middleware('throttle:5,1')
    ->name('inquiries.store');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.attempt');

    Route::middleware('admin')->group(function (): void {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::post('/projects', [AdminDashboardController::class, 'storeProject'])->name('projects.store');
        Route::delete('/projects/{project}', [AdminDashboardController::class, 'destroyProject'])->name('projects.destroy');

        Route::patch('/inquiries/{inquiry}', [AdminDashboardController::class, 'updateInquiryStatus'])->name('inquiries.update');
        Route::delete('/inquiries/{inquiry}', [AdminDashboardController::class, 'destroyInquiry'])->name('inquiries.destroy');
    });
});
