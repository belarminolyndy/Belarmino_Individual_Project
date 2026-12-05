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

    
    
    public function mappedAttributes(array $additional = []): array
    {
        $data = $this->validated()['data'];

        $attributes = $data['attributes'] ?? [];

        if (isset($data['relationships']['user']['data']['id'])) {
            $attributes['user_id'] = $data['relationships']['user']['data']['id'];
        }

        foreach ($additional as $routeParameter => $attribute) {
            $value = $this->route($routeParameter);

            if ($value instanceof \Illuminate\Database\Eloquent\Model) {
                $value = $value->getKey();
            }

            if ($value !== null) {
                $attributes[$attribute] = $value;
            }
        }

        return $attributes;
    }

}   