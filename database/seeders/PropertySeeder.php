<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Property;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Property::factory()->count(100)->create();
        Property::create([
            'title' => 'Apartment in Dubai Marina',
            'location' => 'Dubai',
            'price' => 1200000,
            'bedrooms' => 2,
            'bathrooms' => 2,
            'area_sqft' => 1450,
            'property_type' => 'apartment'
        ]);

        Property::create([
            'title' => 'Villa in Saadiyat Island',
            'location' => 'Abu Dhabi',
            'price' => 4500000,
            'bedrooms' => 5,
            'bathrooms' => 6,
            'area_sqft' => 5200,
            'property_type' => 'villa'
        ]);

    }
}
