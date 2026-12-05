<?php

namespace App\Policies\V1;

use App\Models\User;
use App\Models\Vehicle;
use App\Permissions\V1\Abilities;

class VehiclePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Vehicle $vehicle): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->tokenCan(Abilities::CreateVehicle)
            || $user->tokenCan(Abilities::CreateOwnVehicle);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Vehicle $vehicle): bool
    {
        return $user->tokenCan(Abilities::UpdateVehicle)
            || (
                $user->tokenCan(Abilities::UpdateOwnVehicle)
                && $user->id === $vehicle->user_id
            );
    }

    /**
     * Determine whether the user can replace the model.
     */
    public function replace(User $user, Vehicle $vehicle): bool
    {
        return $user->tokenCan(Abilities::ReplaceVehicle);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Vehicle $vehicle): bool
    {
        return $user->tokenCan(Abilities::DeleteVehicle)
            || (
                $user->tokenCan(Abilities::DeleteOwnVehicle)
                && $user->id === $vehicle->user_id
            );
    }

    public function restore(User $user, Vehicle $vehicle): bool
    {
        return false;
    }

    public function forceDelete(User $user, Vehicle $vehicle): bool
    {
        return false;
    }
}