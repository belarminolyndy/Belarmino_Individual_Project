<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;

/**
 * Validates the body of PATCH /vehicles/{vehicle}:
 * only the fields sent are checked.
 */
class UpdateVehicleRequest extends BaseVehicleRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'data.attributes.vehicle' => 'sometimes|string',
            'data.attributes.description' => 'sometimes|string',
            'data.attributes.status' => 'sometimes|string|in:A,C,H,X',
            'data.relationships.user.data.id' => 'sometimes|integer|exists:users,id',
        ];

        // Regular users cannot change the author of their vehicles.
        if ($this->user()->tokenCan(Abilities::UpdateOwnVehicle)) {
            $rules['data.relationships.user.data.id'] = 'prohibited';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'data.attributes.status.in' => 'Please use A, C, H, or X.',
        ];
    }
}