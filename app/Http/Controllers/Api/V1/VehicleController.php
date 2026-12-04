<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Vehicle;
use App\Http\Resources\V1\VehicleResource;
use App\Http\Filters\V1\VehicleFilter;

/**
 * Handles API requests for vehicles.
 */
class VehicleController extends APIController
{
    /**
     * GET /api/v1/vehicles
     * Returns a paginated list of vehicles.
     */
    public function index(VehicleFilter $filters)
    {
        // Apply the filters from the URL (?status=A, ?vehicle=..., ?include=author...)
        return VehicleResource::collection(
            Vehicle::filter($filters)->paginate()
        );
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