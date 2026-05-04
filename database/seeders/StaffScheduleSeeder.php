<?php

namespace Database\Seeders;

use App\Models\Staff;
use App\Models\StaffSchedule;
use Illuminate\Database\Seeder;

class StaffScheduleSeeder extends Seeder
{
    public function run(): void
    {
        // Create schedules for each staff member (5 days per week)
        Staff::all()->each(function ($staff) {
            // Monday to Friday (0-4)
            for ($day = 0; $day < 5; $day++) {
                StaffSchedule::create([
                    'staff_id' => $staff->id,
                    'day_of_week' => $day,
                    'start_time' => '08:00:00',
                    'end_time' => '17:00:00',
                    'status' => 'active',
                ]);
            }

            // Optional: Create some schedules for weekend (Saturday/Sunday)
            if (rand(0, 1)) {
                StaffSchedule::create([
                    'staff_id' => $staff->id,
                    'day_of_week' => 5, // Saturday
                    'start_time' => '09:00:00',
                    'end_time' => '15:00:00',
                    'status' => 'active',
                ]);
            }
        });
    }
}
