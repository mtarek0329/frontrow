<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CinemaHall;
class CinemaHallSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CinemaHall::create(['name' => 'Main Hall', 'total_seats' => 100]);
        CinemaHall::create(['name' => 'VIP Lounge', 'total_seats' => 50]);
    }
}
