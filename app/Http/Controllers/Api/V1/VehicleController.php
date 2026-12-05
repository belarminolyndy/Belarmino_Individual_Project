<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Vehicle;
use App\Http\Resources\V1\VehicleResource;
use App\Http\Filters\V1\VehicleFilter;
use App\Http\Requests\Api\V1\StoreVehicleRequest;
use App\Http\Requests\Api\V1\ReplaceVehicleRequest;
use App\Http\Requests\Api\V1\UpdateVehicleRequest;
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

    /**
     * PUT /api/v1/vehicles/{vehicle}
     * Replaces the whole vehicle.
     */
    public function replace(ReplaceVehicleRequest $request, Vehicle $vehicle)
    {
        $vehicle->update($request->mappedAttributes());

        return new VehicleResource($vehicle);
    }

    /**
     * PATCH /api/v1/vehicles/{vehicle}
     * Updates only the fields that were sent.
     */
    public function update(UpdateVehicleRequest $request, Vehicle $vehicle)
    {
        if (!$this->isAble('update', $vehicle)) {
            return $this->notAuthorized('You are not authorized to update this vehicle.');
        }

        $vehicle->update($request->mappedAttributes());

        return new VehicleResource($vehicle);
    }
}