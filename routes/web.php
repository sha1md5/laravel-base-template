<?php

declare(strict_types=1);

use App\Enums\Role;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\PreferenceController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])
        ->middleware('guest')
        ->name('login');
    Route::post('login', [AuthController::class, 'login'])
        ->middleware(['guest', 'throttle:login'])
        ->name('login.attempt');
    Route::post('logout', [AuthController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');
    Route::get('dashboard', [AuthController::class, 'dashboard'])
        ->middleware(['auth', 'role:' . Role::Admin->value])
        ->name('dashboard');

    // Unauthenticated — the login screen needs to switch language before sign-in.
    Route::post('preferences/locale', [PreferenceController::class, 'updateLocale'])
        ->name('preferences.locale');
});
