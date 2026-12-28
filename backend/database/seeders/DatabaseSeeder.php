<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\BookingSeeder;
use Database\Seeders\CinemaHallSeeder;
use Database\Seeders\MovieSeeder;
use Database\Seeders\SeatSeeder;
use Database\Seeders\ShowtimeSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            MovieSeeder::class,
            CinemaHallSeeder::class,
            SeatSeeder::class,
            ShowtimeSeeder::class,
        ]);
    }
}
