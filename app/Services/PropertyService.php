<?php

namespace App\Services;

use App\Models\Agent;
use App\Models\Property;
use Illuminate\Validation\ValidationException;

class PropertyService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
     
    }
    public function createProperty(array $data ): Property
    {
        $property = Property::create($data);
        return $property->refresh();
    }

    public function assignAgent(Property $property, Agent $agent): void
    {
        if($property->status !== 'available')
            {
                throw ValidationException::withMessages([
                     'property' => 'Only available properties can be assigned.'
                ]);
            }
        if($agent->status !== 'active')
            {
                throw ValidationException::withMessages([
                     'agent' => 'Only active agents can receive properties.'
                ]);
            }
        $property->agents()->syncWithoutDetaching([
            $agent->id
        ]);
    }
}
