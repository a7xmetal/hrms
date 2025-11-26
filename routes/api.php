<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\EmployeeController;

Route::prefix('v1')->group(function () {

    // Public routes
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);

    // Protected routes
    Route::middleware(['auth:api', 'throttle:api'])->group(function () {

        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me',      [AuthController::class, 'me']);

        // Employee routes
        Route::get('/employees',              [EmployeeController::class, 'index']);
        Route::post('/employees',             [EmployeeController::class, 'store']);
        Route::get('/employees/{id}',         [EmployeeController::class, 'show']);
        Route::put('/employees/{id}',         [EmployeeController::class, 'update']);
        Route::delete('/employees/{id}',      [EmployeeController::class, 'destroy']);
    });
});
