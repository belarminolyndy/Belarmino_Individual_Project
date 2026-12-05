<?php

namespace App\Permissions\V1;

use App\Models\User;

final class Abilities
{
    // Vehicle abilities
    public const CreateVehicle = 'vehicle:create';
    public const CreateOwnVehicle = 'vehicle:own:create';
    public const UpdateVehicle = 'vehicle:update';
    public const UpdateOwnVehicle = 'vehicle:own:update';
    public const ReplaceVehicle = 'vehicle:replace';
    public const DeleteVehicle = 'vehicle:delete';
    public const DeleteOwnVehicle = 'vehicle:own:delete';

    // User management abilities (managers only)
    public const CreateUser = 'user:create';
    public const UpdateUser = 'user:update';
    public const ReplaceUser = 'user:replace';
    public const DeleteUser = 'user:delete';

    /**
     * Returns the abilities assigned to a user.
     */
    public static function getAbilities(User $user): array
    {
        // Managers may act on any vehicle and manage users
        if ($user->is_manager) {
            return [
                self::CreateVehicle,
                self::UpdateVehicle,
                self::ReplaceVehicle,
                self::DeleteVehicle,
                self::CreateUser,
                self::UpdateUser,
                self::ReplaceUser,
                self::DeleteUser,
            ];
        }

        // Regular users may only act on their own vehicles
        return [
            self::CreateOwnVehicle,
            self::UpdateOwnVehicle,
            self::DeleteOwnVehicle,
        ];
    }
}