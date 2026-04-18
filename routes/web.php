<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\DeveloperOfferController;
use App\Http\Controllers\OwnerOfferController;
use Illuminate\Support\Facades\Route;

// Админские маршруты
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/users', [AdminDashboardController::class, 'users'])->name('users');
    Route::put('/users/{user}/role', [AdminDashboardController::class, 'updateUserRole'])->name('users.update-role');
});

// Маршруты рекламодателя
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::resource('offers', OwnerOfferController::class);
});

// Маршруты веб-мастера
Route::middleware(['auth', 'role:developer'])->prefix('developer')->name('developer.')->group(function () {
    Route::get('/offers', [DeveloperOfferController::class, 'index'])->name('offers.index');
    Route::get('/offers/{offer}', [DeveloperOfferController::class, 'show'])->name('offers.show');
});

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
