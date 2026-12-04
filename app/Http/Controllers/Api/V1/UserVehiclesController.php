<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\VehicleFilter;
use App\Http\Resources\V1\VehicleResource;
use App\Models\User;

/**
 * Vehicles that belong to one user: /api/v1/users/{user}/vehicles
 */
class UserVehiclesController extends APIController
{
    /**
     * GET /api/v1/users/{user}/vehicles
     * Lists only this user's vehicles. All VehicleFilter parameters work here too.
     */
    public function index(User $user, VehicleFilter $filters)
    {
        return VehicleResource::collection(
            $user->vehicles()->filter($filters)->paginate()
        );
    }
}