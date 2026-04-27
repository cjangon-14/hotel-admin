<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = Room::all();
        $guests = Guest::all();

        if ($rooms->isEmpty() || $guests->isEmpty()) {
            return;
        }

        Booking::factory()
            ->count(20)
            ->make()
            ->each(function ($booking) use ($rooms, $guests) {
                $booking->room_id = $rooms->random()->id;
                $booking->guest_id = $guests->random()->id;
                $booking->save();
            });
    }
}
