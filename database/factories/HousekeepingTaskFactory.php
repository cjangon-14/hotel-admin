<?php

namespace Database\Factories;

use App\Models\HousekeepingTask;
use App\Models\Room;
use App\Models\Staff;
use Illuminate\Database\Eloquent\Factories\Factory;

class HousekeepingTaskFactory extends Factory
{
    protected $model = HousekeepingTask::class;

    public function definition(): array
    {
        return [
            'room_id' => Room::factory(),
            'staff_id' => Staff::factory()->state([ 'role' => 'housekeeping' ]),
            'task_type' => $this->faker->randomElement(['cleaning', 'maintenance', 'inspection']),
            'status' => $this->faker->randomElement(['pending', 'in_progress', 'completed']),
            'priority' => $this->faker->randomElement(['low', 'medium', 'high', 'urgent']),
            'description' => $this->faker->sentence(),
            'completed_at' => $this->faker->optional(0.5)->dateTimeBetween('-2 days', 'now'),
        ];
    }
}
