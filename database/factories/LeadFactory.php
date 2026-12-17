<?php

namespace Database\Factories;

use App\Models\Agent;
use App\Models\Client;
use App\Models\Lead;
use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lead>
 */
class LeadFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'property_id' => Property::factory(),
            'agent_id' => Agent::factory(),
            'source' => 'manual',
            'message' => fake()->sentence(),
            'status' => 'new'
        ];
    }
}
