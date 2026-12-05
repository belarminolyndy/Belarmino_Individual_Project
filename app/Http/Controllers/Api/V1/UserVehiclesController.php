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

class UserVehiclesController extends APIController
{
    /**
     * GET /api/v1/users/{user}/vehicles
     */
    public function index(User $user, VehicleFilter $filters)
    {
        return VehicleResource::collection(
            $user->vehicles()->filter($filters)->paginate()
        );
    }

    /**
     * POST /api/v1/users/{user}/vehicles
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
    * PUT /api/v1/users/{user}/vehicles/{vehicle}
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
    * PATCH /api/v1/users/{user}/vehicles/{vehicle}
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
    * DELETE /api/v1/users/{user}/vehicles/{vehicle}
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