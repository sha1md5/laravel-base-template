<?php

declare(strict_types=1);

use App\Enums\Role;
use App\Http\Controllers\Api\HealthController;
use Illuminate\Support\Facades\Route;

Route::get('health', HealthController::class)
    ->middleware(['auth:sanctum', 'role:' . Role::Admin->value])
    ->name('health');
