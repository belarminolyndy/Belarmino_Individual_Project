<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Vehicle;
use App\Http\Resources\V1\VehicleResource;

/**
 * Handles API requests for vehicles.
 */
class VehicleController extends APIController
{
    /**
     * GET /api/v1/vehicles
     * Returns a paginated list of vehicles.
     */
    public function index()
    {
        // ?include=author: eager load the users in one extra query
        if ($this->include('author')) {
            return VehicleResource::collection(Vehicle::with('user')->paginate());
        }

        return VehicleResource::collection(Vehicle::paginate());
    }

    /**
     * GET /api/v1/vehicles/{vehicle}
     * Returns one vehicle.
     */
    public function show(Vehicle $vehicle)
    {
        // ?include=author: load the user of this vehicle
        if ($this->include('author')) {
            return new VehicleResource($vehicle->load('user'));
        }

        return new VehicleResource($vehicle);
    }
}