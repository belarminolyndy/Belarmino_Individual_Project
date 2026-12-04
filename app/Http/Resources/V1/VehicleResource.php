<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\V1\UserResource;

/**
 * Transforms a Vehicle model into the JSON structure our API returns.
 */
class VehicleResource extends JsonResource
{
    /**
     * Build the array that becomes the JSON response.
     */
    public function toArray(Request $request): array
    {
        return [
            // What kind of object this is
            'type' => 'vehicle',
            'id' => $this->id,

            // The vehicle's own fields, renamed to camelCase for the client
            'attributes' => [
                'vehicle' => $this->vehicle,
                // Shown on the detail page only; hidden on the list endpoints
                'description' => $this->when(
                    !$request->routeIs(['vehicles.index', 'users.vehicles.index']),
                    $this->description
                ),
                'status' => $this->status,
                'createdAt' => $this->created_at,
                'updatedAt' => $this->updated_at,
            ],

            // Related objects: for now only the id of the author
            'relationships' => [
                'author' => [
                    'data' => [
                        'type' => 'user',
                        'id' => $this->user_id,
                    ],
                    // Link to the author's own endpoint
                    'links' => [
                        'self' => route('authors.show', ['author' => $this->user_id]),
                    ],
                ],
            ],

            // The author data, present only when requested with ?include=author
            'includes' => new UserResource($this->whenLoaded('user')),

            // Link to this vehicle
            'links' => [
                'self' => route('vehicles.show', ['vehicle' => $this->id]),
            ],
        ];
    }
}