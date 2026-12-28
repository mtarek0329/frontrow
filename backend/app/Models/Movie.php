<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    /** @use HasFactory<\Database\Factories\MovieFactory> */
    use HasFactory;

    protected $fillable = [
    'title',
    'description',
    'duration_minutes',
    'genre',
    'rating',
    'price',
    'image_url'
    ];

    public function showtimes()
    {
        return $this->hasMany(Showtime::class);
    }
}
