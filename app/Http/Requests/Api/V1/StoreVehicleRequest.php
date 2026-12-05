<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;

class StoreVehicleRequest extends BaseVehicleRequest
{
    public function rules(): array
    {
        $user = $this->user();

        $userRule = [
            'sometimes',
            'integer',
            'exists:users,id',
        ];

        // Regular users may only create vehicles for themselves.
        if (!$user->tokenCan(Abilities::CreateVehicle)) {
            $userRule[] = 'in:' . $user->id;
        }

        return [
            'data' => ['required', 'array'],
            'data.attributes' => ['required', 'array'],
            'data.attributes.vehicle' => ['required', 'string', 'max:255'],
            'data.attributes.description' => ['required', 'string'],
            'data.attributes.status' => ['required', 'string', 'in:A,H,C,X'],
            'data.relationships.user.data.id' => $userRule,
        ];
    }

    public function mappedAttributes(array $additional = []): array
    {
        $attributes = parent::mappedAttributes($additional);

        // Default owner is the logged-in user when no owner is provided.
        if (!isset($attributes['user_id'])) {
            $attributes['user_id'] = $this->user()->id;
        }

        return $attributes;
    }
}