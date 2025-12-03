<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\EmployeeController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\RoleController;

Route::prefix('v1')->group(function () {

    // Public routes
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);

    // Protected routes
    Route::middleware(['auth:api', 'throttle:api'])->group(function () {

        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me',      [AuthController::class, 'me']);


        // Employee routes (admin + hr)

        // Route::apiResource('employees', EmployeeController::class)
        //     ->middleware('role:admin,hr');
        Route::middleware(['role:admin,hr'])->group(function () {
            // Employee routes
            Route::get('/employees',              [EmployeeController::class, 'index']);
            Route::post('/employees',             [EmployeeController::class, 'store']);
            Route::get('/employees/{id}',         [EmployeeController::class, 'show']);
            Route::put('/employees/{id}',         [EmployeeController::class, 'update']);
            Route::delete('/employees/{id}',      [EmployeeController::class, 'destroy']);
        });



        //Department routes
        // Route::apiResource('departments', DepartmentController::class);

        Route::apiResource('departments', DepartmentController::class)
            ->middleware('role:admin,hr');



        //admin only:
        Route::post('assign-role', [RoleController::class, 'assign'])
            ->middleware('role:admin');
        //1))POST assign-role → this is the API endpoint URL.
        // Example: POST /api/v1/assign-role
        //2)[RoleController::class, 'assign'] → calls the assign() method in your RoleController.
        // That method takes a user_id and a role_id from the request.
        // It assigns that role to the user (using syncWithoutDetaching) and stores the assigned_at timestamp in the pivot table.
        //3))->middleware('role:admin') → only users with the admin role can hit this endpoint.// A normal employee or HR cannot assign roles.
    });
});
