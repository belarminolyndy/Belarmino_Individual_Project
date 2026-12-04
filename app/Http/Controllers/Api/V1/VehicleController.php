<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Vehicle;
use App\Http\Resources\V1\VehicleResource;
use App\Http\Filters\V1\VehicleFilter;
use App\Http\Requests\Api\V1\StoreVehicleRequest;
use Illuminate\Http\Response;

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

    /**
     * POST /api/v1/vehicles
     * Creates a new vehicle.
     */
    public function store(StoreVehicleRequest $request)
    {
        $vehicle = Vehicle::create(
            $request->mappedAttributes()
        );

        return (new VehicleResource($vehicle))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * DELETE /api/v1/vehicles/{vehicle}
     * Deletes the vehicle.
     */
    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();

        return $this->ok('Vehicle successfully deleted');
    }
}