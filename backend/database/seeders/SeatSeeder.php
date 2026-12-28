<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Seat;
use App\Models\CinemaHall;


class SeatSeeder extends Seeder
{
    public function run(): void
    {
        $halls = CinemaHall::all();

        foreach ($halls as $hall) {
            for ($i = 1; $i <= $hall->total_seats; $i++) {
                Seat::create([
                    'hall_id' => $hall->id,
                    'seat_number' => 'S' . $i,
                    'seat_type' => $i <= 10 ? 'vip' : 'standard',
                ]);
            }
        }
    }
}

