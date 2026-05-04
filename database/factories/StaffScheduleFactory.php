<?php

namespace Database\Factories;

use App\Models\Staff;
use App\Models\StaffSchedule;
use Illuminate\Database\Eloquent\Factories\Factory;

class StaffScheduleFactory extends Factory
{
    protected $model = StaffSchedule::class;

    public function definition(): array
    {
        return [
            'staff_id' => Staff::factory(),
            'day_of_week' => $this->faker->numberBetween(0, 6), // 0 = Monday, 6 = Sunday
            'start_time' => $this->faker->time('H:i:s', '06:00:00'),
            'end_time' => $this->faker->time('H:i:s', '18:00:00'),
            'status' => $this->faker->randomElement(['active', 'inactive']),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}
