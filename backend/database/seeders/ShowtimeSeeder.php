<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Showtime;
use App\Models\Movie;
use App\Models\CinemaHall;
use Carbon\Carbon;

class ShowtimeSeeder extends Seeder
{
    public function run(): void
    {
        $movie = Movie::first();
        $hall = CinemaHall::first();

        Showtime::create([
            'movie_id' => $movie->id,
            'hall_id' => $hall->id,
            'show_date' => now()->toDateString(),
            'start_time' => '18:00:00',
            'end_time' => '20:30:00',
        ]);
    }
}

