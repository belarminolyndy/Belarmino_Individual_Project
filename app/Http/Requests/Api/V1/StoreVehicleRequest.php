<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;

class StoreVehicleRequest extends BaseVehicleRequest
{
    public function rules(): array
    {
        $rules = [
            'data.attributes.vehicle' => ['required', 'string', 'max:255'],
            'data.attributes.description' => ['required', 'string'],
            'data.attributes.status' => ['required', 'string', 'in:A,H,C,X'],
        ];

        return $rules;
    }
}