<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Support\Facades\Route;

Route::post('auth/login', [AuthController::class, 'login'])
    ->middleware('throttle:login')
    ->name('auth.login');

Route::post('auth/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum')
    ->name('auth.logout');

Route::middleware('auth:sanctum')->prefix('user')->name('user.')->group(function () {
    Route::get('me', [UserController::class, 'me'])->name('me');
    Route::patch('locale', [UserController::class, 'updateLocale'])->name('locale.update');
});
