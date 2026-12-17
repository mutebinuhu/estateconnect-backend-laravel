<?php

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;


/**
 * @extends Factory<Property>
 */
class PropertyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "title"=>fake()->randomElement([
                'Luxury Apartment',
                'Modern Villa',
                'Executive Townhouse'
            ]),
            "description"=>fake()->paragraph(),
            "location"=>fake()->randomElement([
                'Abu Dhabi',
                'Dubai',
                'Sharjah',
                'Ajman'
            ]),
            "price"=>fake()->numberBetween(300000, 5000000),
            'currency' => 'AED',
            'bedrooms' => fake()->numberBetween(1, 6),
            'bathrooms' => fake()->numberBetween(1, 7),
            'area_sqft' => fake()->numberBetween(500, 6000),
             'property_type' => fake()->randomElement([
                'apartment',
                'villa',
                'townhouse'
            ]),
            'status' => fake()->randomElement([
                'available',
                'sold',
                'rented'
            ])
        ];
    }

    public function available():static
    {
        return $this->state(fn(array $attributes)=>[
            "status"=>"available"
        ]);
    }
    public function sold():static
    {
        return $this->state(fn(array $attributes)=>[
            "status"=>"sold"
        ]);
    }
}
