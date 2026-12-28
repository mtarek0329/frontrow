<?php

namespace App\Policies;

use App\Models\CinemaHall;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CinemaHallPolicy
{
    public function viewAny(User $user): bool {
        return true;
    }

    public function view(User $user, CinemaHall $hall): bool {
        return true;
    }

    public function create(User $user): bool {
        return $user->role === 'admin';
    }

    public function update(User $user, CinemaHall $hall): bool {
        return $user->role === 'admin';
    }

    public function delete(User $user, CinemaHall $hall): bool {
        return $user->role === 'admin';
    }
}
