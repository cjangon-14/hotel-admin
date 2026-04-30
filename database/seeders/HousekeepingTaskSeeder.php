<?php

namespace Database\Seeders;

use App\Models\HousekeepingTask;
use App\Models\Room;
use App\Models\Staff;
use Illuminate\Database\Seeder;

class HousekeepingTaskSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = Room::all();
        $staff = Staff::housekeeping()->active()->get();

        if ($rooms->isEmpty() || $staff->isEmpty()) {
            return;
        }

        HousekeepingTask::factory()->count(30)->make()->each(function ($task) use ($rooms, $staff) {
            $task->room_id = $rooms->random()->id;
            $task->staff_id = $staff->random()->id;
            $task->save();
        });
    }
}
