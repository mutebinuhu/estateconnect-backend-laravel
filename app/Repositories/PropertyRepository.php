<?php

namespace App\Repositories;

use App\Models\Property;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PropertyRepository
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function create(array $data):Property
    {
        return Property::create($data)->refresh();
    }
   public function searchAvailable(
        string $location,
        int $maxPrice,
        int $perPage = 15
    ): LengthAwarePaginator
    {
        return Property::available()
            ->inLocation($location)
            ->maxPrice($maxPrice)
            ->orderBy('price')
            ->paginate($perPage);
    }
}
