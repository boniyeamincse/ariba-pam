<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ServerController;

Route::group([
    'middleware' => 'api',
    'prefix' => 'auth'
], function ($router) {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout']); // Protected by auth:api check inside controller or middleware
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::post('me', [AuthController::class, 'me']);
});

// Protected Routes
Route::middleware(['auth:api'])->group(function () {
    Route::post('/mfa/setup', [App\Http\Controllers\MfaController::class, 'setup']);
    Route::post('/mfa/verify', [App\Http\Controllers\MfaController::class, 'verify']);

    Route::middleware(['role:admin'])->group(function () {
        Route::apiResource('servers', ServerController::class);
    });
});
