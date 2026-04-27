<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\Staff;
use Illuminate\Database\Seeder;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        Property::all()->each(function ($property) {
            Staff::factory()->count(5)->create([
                'property_id' => $property->id,
            ]);
        });
    }
}
