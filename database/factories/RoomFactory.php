<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

class RoomFactory extends Factory
{
    protected $model = Room::class;

    public function definition(): array
    {
        return [
            'property_id' => Property::factory(),
            'room_number' => $this->faker->unique()->numberBetween(100, 500),
            'type' => $this->faker->randomElement(['single', 'double', 'suite', 'deluxe']),
            'capacity' => $this->faker->randomElement([1, 2, 3, 4]),
            'rate' => $this->faker->randomFloat(2, 60, 350),
            'status' => $this->faker->randomElement(['clean', 'occupied', 'vacant', 'maintenance']),
            'description' => $this->faker->sentence(),
            'active' => true,
        ];
    }
}
