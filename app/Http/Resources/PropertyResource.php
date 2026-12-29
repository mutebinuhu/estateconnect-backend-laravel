<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PropertyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
        'id' => $this->id,
        'title' => $this->title,
        'description' => $this->description,
        'location' => $this->location,
        'price' => $this->price,
        'currency' => $this->currency,
        'bedrooms' => $this->bedrooms,
        'bathrooms' => $this->bathrooms,
        'area_size' => $this->area_sqft,
        'property_type' => $this->property_type,
        'status' => $this->status,
        'is_available' => $this->status === 'available',
        'agents'=>AgentResource::collection($this->whenLoaded('agents'))
        ];
    }
}
