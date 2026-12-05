<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\VehicleFilter;
use App\Http\Requests\Api\V1\StoreVehicleRequest;
use App\Http\Requests\Api\V1\ReplaceVehicleRequest;
use App\Http\Requests\Api\V1\UpdateVehicleRequest;
use App\Http\Resources\V1\VehicleResource;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\Response;

/**
 * Manages vehicles belonging to specific users.
 *
 * @group User Vehicles
 *
 * APIs for managing vehicles associated with a user account.
 */
class UserVehiclesController extends APIController
{
    /**
     * Display vehicles belonging to the specified user.
     *
     * @authenticated
     * @urlParam user integer required The ID of the user. Example: 1
     * @queryParam filter[vehicle] string Filter vehicles by name. Example: Toyota
     *
     * @response 200 scenario="Success"
     * @response 404 scenario="User not found"
     */
    public function index(User $user, VehicleFilter $filters)
    {
        return VehicleResource::collection(
            $user->vehicles()->filter($filters)->paginate()
        );
    }

    /**
     * Create a vehicle under the specified user.
     *
     * @authenticated
     * @urlParam user integer required The ID of the user. Example: 1
     * @bodyParam data.attributes.vehicle string required The vehicle name. Example: Toyota Vios
     * @bodyParam data.attributes.description string required The vehicle description. Example: White sedan, 2022 model.
     * @bodyParam data.attributes.status string required The vehicle status: A, H, C, or X. Example: A
     *
     * @response 201 scenario="Created"
     * @response 403 scenario="Forbidden"
     * @response 422 scenario="Validation error"
     */
    public function store(StoreVehicleRequest $request, User $user)
    {
        if (!$this->isAble('create', Vehicle::class)) {
            return $this->notAuthorized('You are not authorized to create vehicles.');
        }

        // Regular users can only create vehicles under their own account.
        if (
            $request->user()->tokenCan(\App\Permissions\V1\Abilities::CreateOwnVehicle)
            && $request->user()->id !== $user->id
        ) {
            return $this->notAuthorized('You can only create vehicles under your own account.');
        }

        $vehicle = $user->vehicles()->create(
            $request->mappedAttributes()
        );

        return (new VehicleResource($vehicle))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Replace a vehicle belonging to the specified user.
     *
     * @authenticated
     * @urlParam user integer required The ID of the user. Example: 1
     * @urlParam vehicle integer required The ID of the vehicle. Example: 1
     * @bodyParam data.attributes.vehicle string required The vehicle name. Example: Toyota Vios
     * @bodyParam data.attributes.description string required The vehicle description. Example: White sedan, 2022 model.
     * @bodyParam data.attributes.status string required The vehicle status: A, H, C, or X. Example: A
     *
     * @response 200 scenario="Replaced"
     * @response 403 scenario="Forbidden"
     * @response 422 scenario="Validation error"
     */
    public function replace(
        ReplaceVehicleRequest $request,
        User $user,
        Vehicle $vehicle
    ) {
        if (!$this->isAble('replace', $vehicle)) {
            return $this->notAuthorized('You are not authorized to replace this vehicle.');
        }

        $vehicle->update(
            $request->mappedAttributes(['user' => 'user_id'])
        );

        return new VehicleResource($vehicle);
    }

    /**
     * Update a vehicle belonging to the specified user.
     *
     * @authenticated
     * @urlParam user integer required The ID of the user. Example: 1
     * @urlParam vehicle integer required The ID of the vehicle. Example: 1
     * @bodyParam data.attributes.vehicle string The vehicle name. Example: Toyota Vios
     * @bodyParam data.attributes.description string The vehicle description. Example: White sedan, 2022 model.
     * @bodyParam data.attributes.status string The vehicle status: A, H, C, or X. Example: A
     *
     * @response 200 scenario="Updated"
     * @response 403 scenario="Forbidden"
     * @response 422 scenario="Validation error"
     */
    public function update(
        UpdateVehicleRequest $request,
        User $user,
        Vehicle $vehicle
    ) {
        if (!$this->isAble('update', $vehicle)) {
            return $this->notAuthorized('You are not authorized to update this vehicle.');
        }

        $vehicle->update($request->mappedAttributes());

        return new VehicleResource($vehicle);
    }

    /**
     * Delete a vehicle belonging to the specified user.
     *
     * @authenticated
     * @urlParam user integer required The ID of the user. Example: 1
     * @urlParam vehicle integer required The ID of the vehicle. Example: 1
     *
     * @response 200 scenario="Deleted" {"message":"Vehicle successfully deleted","status":200}
     * @response 403 scenario="Forbidden"
     * @response 404 scenario="Vehicle not found"
     */
    public function destroy(User $user, Vehicle $vehicle)
    {
        if (!$this->isAble('delete', $vehicle)) {
            return $this->notAuthorized('You are not authorized to delete this vehicle.');
        }

        $vehicle->delete();

        return $this->ok('Vehicle successfully deleted');
    }
}