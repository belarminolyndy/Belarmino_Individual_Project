<?php

use App\Http\Controllers\Api\V1\VehicleController;
use Illuminate\Support\Facades\Route;

// apiResource creates the standard REST routes; only() keeps just the ones we need now.
// GET /api/v1/vehicles -> VehicleController@index
Route::apiResource('vehicles', VehicleController::class)->only(['index']);