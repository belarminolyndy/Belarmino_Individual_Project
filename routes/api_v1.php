<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\VehicleController;
use App\Http\Controllers\Api\V1\AuthorsController;
use App\Http\Controllers\Api\V1\UserVehiclesController;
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

    // Vehicles of one user
    Route::apiResource('users.vehicles', UserVehiclesController::class)->only(['index']);
});