<?php
namespace App\Policies;

use App\Models\Mascota;
use App\Models\User;

class MascotaPolicy
{
    public function view(User $user, Mascota $mascota): bool {
        return $user->id === $mascota->user_id || $user->role === 'admin';
    }

    public function update(User $user, Mascota $mascota): bool {
        return $user->id === $mascota->user_id || $user->role === 'admin';
    }

    public function delete(User $user, Mascota $mascota): bool {
        return $user->id === $mascota->user_id || $user->role === 'admin';
    }
}