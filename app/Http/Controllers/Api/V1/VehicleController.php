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
 *
 * @group Vehicles
 *
 * APIs for managing vehicles.
 */
class VehicleController extends APIController
{
    /**
     * Display a listing of vehicles.
     *
     * @queryParam filter[vehicle] string Filter vehicles by vehicle name. Example: Toyota
     * @queryParam include string Include related resources. Example: user
     *
     * @response 200 scenario="Success" {"data":[{"id":1,"type":"vehicles","attributes":{"vehicle":"Toyota Vios","description":"White sedan","status":"A"}}]}
     */
    public function index(VehicleFilter $filters)
    {
        return VehicleResource::collection(
            Vehicle::filter($filters)->paginate()
        );
    }

    /**
     * Display the specified vehicle.
     *
     * @urlParam vehicle integer required The ID of the vehicle. Example: 1
     * @queryParam include string Include related resources. Example: author
     *
     * @response 200 scenario="Success" {"data":{"id":1,"type":"vehicles","attributes":{"vehicle":"Toyota Vios","description":"White sedan","status":"A"}}}
     * @response 404 scenario="Vehicle not found"
     */
    public function show(Vehicle $vehicle)
    {
        if ($this->include('author')) {
            return new VehicleResource($vehicle->load('user'));
        }

        return new VehicleResource($vehicle);
    }

    /**
     * Store a newly created vehicle.
     *
     * @bodyParam data.attributes.vehicle string required The vehicle name. Example: Toyota Vios
     * @bodyParam data.attributes.description string required The vehicle description. Example: White sedan, 2022 model.
     * @bodyParam data.attributes.status string required The vehicle status: A, H, C, or X. Example: A
     * @bodyParam data.relationships.user.data.id integer The ID of the assigned user. Example: 1
     *
     * @response 201 scenario="Created" {"data":{"id":1,"type":"vehicles","attributes":{"vehicle":"Toyota Vios","description":"White sedan, 2022 model.","status":"A"}}}
     * @response 422 scenario="Validation error"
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
     * Remove the specified vehicle.
     *
     * @urlParam vehicle integer required The ID of the vehicle. Example: 1
     *
     * @response 200 scenario="Deleted" {"message":"Vehicle successfully deleted","status":200}
     * @response 404 scenario="Vehicle not found"
     */
    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();

        return $this->ok('Vehicle successfully deleted');
    }

    /**
     * Replace the specified vehicle.
     *
     * @urlParam vehicle integer required The ID of the vehicle. Example: 1
     * @bodyParam data.attributes.vehicle string required The vehicle name. Example: Toyota Vios
     * @bodyParam data.attributes.description string required The vehicle description. Example: White sedan, 2022 model.
     * @bodyParam data.attributes.status string required The vehicle status: A, H, C, or X. Example: A
     * @bodyParam data.relationships.user.data.id integer The ID of the assigned user. Example: 1
     *
     * @response 200 scenario="Replaced"
     * @response 422 scenario="Validation error"
     */
    public function replace(ReplaceVehicleRequest $request, Vehicle $vehicle)
    {
        $vehicle->update($request->mappedAttributes());

        return new VehicleResource($vehicle);
    }

    /**
     * Update the specified vehicle.
     *
     * @urlParam vehicle integer required The ID of the vehicle. Example: 1
     * @bodyParam data.attributes.vehicle string The vehicle name. Example: Toyota Vios
     * @bodyParam data.attributes.description string The vehicle description. Example: White sedan, 2022 model.
     * @bodyParam data.attributes.status string The vehicle status: A, H, C, or X. Example: A
     *
     * @response 200 scenario="Updated"
     * @response 403 scenario="Forbidden"
     * @response 422 scenario="Validation error"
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