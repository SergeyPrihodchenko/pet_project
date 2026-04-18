<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\DeveloperOfferController;
use App\Http\Controllers\OwnerOfferController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/users', [AdminDashboardController::class, 'users'])->name('users');
    Route::put('/users/{user}/role', [AdminDashboardController::class, 'updateUserRole'])->name('users.update-role');
    Route::get('/offers', [AdminDashboardController::class, 'offers'])->name('offers');
    Route::get('/channels', [AdminDashboardController::class, 'channels'])->name('channels');
    Route::post('/channels', [AdminDashboardController::class, 'storeChannel'])->name('channels.store');
    Route::put('/channels/{channel}', [AdminDashboardController::class, 'updateChannel'])->name('channels.update');
    Route::delete('/channels/{channel}', [AdminDashboardController::class, 'destroyChannel'])->name('channels.destroy');
})->middleware('role:admin'); // Админ проверка

// Маршруты рекламодателя (доступны админу через логику в middleware)
Route::middleware(['auth'])->prefix('owner')->name('owner.')->group(function () {
    Route::resource('offers', OwnerOfferController::class);
})->middleware('role:owner'); // Проверка роли (админ пройдет)

// Маршруты веб-мастера (доступны админу через логику в middleware)
Route::middleware(['auth'])->prefix('developer')->name('developer.')->group(function () {
    Route::get('/offers', [DeveloperOfferController::class, 'index'])->name('offers.index');
    Route::get('/offers/{offer}', [DeveloperOfferController::class, 'show'])->name('offers.show');
})->middleware('role:developer'); // Проверка роли (админ пройдет)

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
