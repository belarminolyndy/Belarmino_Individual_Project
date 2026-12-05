<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;

class StoreVehicleRequest extends BaseVehicleRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $user = $this->user();

        $userRule = [
            'sometimes',
            'integer',
            'exists:users,id',
        ];

        // Regular users may only create vehicles for themselves.
        if (!$user?->tokenCan(Abilities::CreateVehicle)) {
            $userRule[] = 'in:' . ($user?->id ?? 0);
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

    public function bodyParameters(): array
    {
        $documentation = [
            'data.attributes.vehicle' => [
                'description' => 'The vehicle name.',
                'example' => 'Toyota Vios',
            ],
            'data.attributes.description' => [
                'description' => 'The vehicle description.',
                'example' => 'White sedan, 2022 model.',
            ],
            'data.attributes.status' => [
                'description' => 'The vehicle status: A, H, C, or X.',
                'example' => 'A',
            ],
        ];

        if ($this->is('api/v1/users/*/vehicles')) {
            $documentation['user'] = [
                'description' => 'The ID of the user from the URL.',
                'example' => 1,
            ];
        } else {
            $documentation['data.relationships.user.data.id'] = [
                'description' => 'The ID of the user assigned to the vehicle.',
                'example' => 1,
            ];
        }

        return $documentation;
    }
}