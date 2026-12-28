<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Movie;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
                Movie::create([
            'title' => 'Inception',
            'description' => 'A skilled thief who steals corporate secrets using dream-sharing technology.',
            'duration_minutes' => 148,
            'genre' => 'Sci-Fi',
            'rating' => 8.8,
            'price' => 12.50,
            'image_url' => 'https://example.com/inception.jpg',
        ]);

        Movie::create([
            'title' => 'The Dark Knight',
            'description' => 'Batman faces the Joker in this gritty crime drama.',
            'duration_minutes' => 152,
            'genre' => 'Action',
            'rating' => 9.0,
            'price' => 12.50,
            'image_url' => 'https://example.com/dark_knight.jpg',
        ]);
    }
}
