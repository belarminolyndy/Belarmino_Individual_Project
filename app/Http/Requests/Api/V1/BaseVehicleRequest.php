<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class BaseVehicleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [];
    }

    
    public function mappedAttributes(): array
    {
        $data = $this->validated()['data'];

        $attributes = $data['attributes'] ?? [];

        if (isset($data['relationships']['user']['data']['id'])) {
          $attributes['user_id'] = $data['relationships']['user']['data']['id'];
     }

      return $attributes;
    }

}   