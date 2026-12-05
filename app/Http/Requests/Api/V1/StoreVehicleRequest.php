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
            'data.relationships.user.data.id' => ['required', 'integer', 'exists:users,id'],
        ];

        // Regular users can only create vehicles under their own user ID.
        $user = $this->user();

        if ($user->tokenCan(Abilities::CreateOwnVehicle)) {
            $rules['data.relationships.user.data.id'][] = 'size:' . $user->id;
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'data.attributes.status.in' => 'The selected status is invalid.',
        ];
    }
}