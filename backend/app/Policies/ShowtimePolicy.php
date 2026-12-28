<?php

namespace App\Policies;

use App\Models\Showtime;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ShowtimePolicy
{
    public function viewAny(?User $user): bool {
        return true;
    }

    public function view(?User $user, Showtime $showtime): bool {
        return true;
    }

    public function create(User $user): bool {
        return $user->role === 'admin';
    }

    public function update(User $user, Showtime $showtime): bool {
        return $user->role === 'admin';
    }

    public function delete(User $user, Showtime $showtime): bool {
        return $user->role === 'admin';
    }
}
