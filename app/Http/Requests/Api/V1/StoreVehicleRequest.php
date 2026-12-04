<?php

namespace App\Http\Requests\Api\V1;

class StoreVehicleRequest extends BaseVehicleRequest
{
    public function rules(): array
    {
        return [
            'data.attributes.vehicle' => ['required', 'string', 'max:255'],
            'data.attributes.description' => ['required', 'string'],
            'data.attributes.status' => ['required', 'string', 'in:A,H,C,X'],
            'data.relationships.user.data.id' => ['required', 'integer', 'exists:users,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'data.attributes.status.in' => 'The selected status is invalid.',
        ];
    }
}