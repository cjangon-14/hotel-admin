<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        Property::all()->each(function (Property $property) {
            Room::factory()->count(10)->create([
                'property_id' => $property->id,
            ]);
        });
    }
}
