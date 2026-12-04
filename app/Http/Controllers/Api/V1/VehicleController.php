<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Http\Resources\V1\VehicleResource;

class VehicleController extends Controller
{
    /**
     * GET /api/v1/vehicles
     * Returns a paginated list (15 per page). Each vehicle is transformed by VehicleResource.
     */
    public function index()
    {
        return VehicleResource::collection(Vehicle::paginate());
    }

    /**
     * GET /api/v1/vehicles/{vehicle}
     * Returns one vehicle. Laravel loads it from the URL (route model binding)
     * and answers 404 by itself when it does not exist.
     */
    public function show(Vehicle $vehicle)
    {
        return new VehicleResource($vehicle);
    }
}