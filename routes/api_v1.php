<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\VehicleController;
use App\Http\Controllers\Api\V1\AuthorsController;
use App\Http\Controllers\Api\V1\UserVehiclesController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Support\Facades\Route;

// Public routes: no token needed
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Protected routes: the auth:api middleware rejects requests without a valid token (401)
Route::middleware('auth:api')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
        Route::post('refresh', [AuthController::class, 'refresh']);
    });

    // GET /vehicles (list), GET /vehicles/{vehicle} (one vehicle), POST /vehicles (create)
    Route::apiResource('vehicles', VehicleController::class)->only(['index', 'show', 'store', 'destroy']);

    // PUT replaces the whole vehicle (our own method name: replace)
    Route::put('vehicles/{vehicle}', [VehicleController::class, 'replace']);

    // PATCH updates only the supplied vehicle fields
    Route::patch('vehicles/{vehicle}', [VehicleController::class, 'update']);

    // Authors are read only: list and show
    Route::apiResource('authors', AuthorsController::class)->only(['index', 'show']);

    // User management routes
    Route::apiResource('users', UserController::class)->only([
        'index',
        'store',
        'show',
        'destroy'
    ]);

    // PUT replaces the whole user
    Route::put('users/{user}', [UserController::class, 'replace']);

    // PATCH updates only the supplied user fields
    Route::patch('users/{user}', [UserController::class, 'update']);
    // Vehicles of one user
   
    Route::scopeBindings()->group(function () {
        Route::get('users/{user}/vehicles', [UserVehiclesController::class, 'index']);
        Route::post('users/{user}/vehicles', [UserVehiclesController::class, 'store']);

        Route::put('users/{user}/vehicles/{vehicle}', [UserVehiclesController::class, 'replace']);
        Route::patch('users/{user}/vehicles/{vehicle}', [UserVehiclesController::class, 'update']);
        Route::delete('users/{user}/vehicles/{vehicle}', [UserVehiclesController::class, 'destroy']);
    });

});