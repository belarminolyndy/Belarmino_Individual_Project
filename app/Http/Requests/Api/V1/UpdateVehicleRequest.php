<?php

namespace App\Http\Requests\Api\V1;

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

    /**
     * "sometimes" means validate a field only when it was sent.
     */
    public function rules(): array
    {
        return [
            'data.attributes.vehicle' => 'sometimes|string',
            'data.attributes.description' => 'sometimes|string',
            'data.attributes.status' => 'sometimes|string|in:A,C,H,X',
            'data.relationships.user.data.id' => 'sometimes|integer|exists:users,id',
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'data.attributes.status.in' => 'Please use A, C, H, or X.',
        ];
    }
}