<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CinemaHall extends Model
{
    /** @use HasFactory<\Database\Factories\CinemaHallFactory> */
    use HasFactory;

    protected $fillable = [
    'name',
    'total_seats'
    ];

    public function seats()
    {
        return $this->hasMany(Seat::class, 'hall_id');
    }

    public function showtimes()
    {
        return $this->hasMany(Showtime::class, 'hall_id');
    }
}
