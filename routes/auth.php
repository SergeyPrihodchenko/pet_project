<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::middleware('guest')->group(function () {
    // Регистрация
    Volt::route('register', 'pages.auth.register')
        ->name('register');
    
    // POST маршрут для обработки регистрации
    Route::post('register', [RegisteredUserController::class, 'store'])
        ->name('register');

    // Вход
    Volt::route('login', 'pages.auth.login')
        ->name('login');
    
    // POST маршрут для обработки входа
    Route::post('login', [AuthenticatedSessionController::class, 'store'])
        ->name('login');

    Volt::route('forgot-password', 'pages.auth.forgot-password')
        ->name('password.request');

    Volt::route('reset-password/{token}', 'pages.auth.reset-password')
        ->name('password.reset');
});

Route::middleware('auth')->group(function () {
    Volt::route('verify-email', 'pages.auth.verify-email')
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Volt::route('confirm-password', 'pages.auth.confirm-password')
        ->name('password.confirm');

    // Выход
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});