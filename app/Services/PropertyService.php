<?php

namespace App\Services;

use App\Models\Property;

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
}
