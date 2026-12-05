<?php

namespace App\Policies;

use App\Models\Cassette;
use App\Models\User;

class CassettePolicy
{
    // Boleh read: pemilik; kaset publik (semua user login); kaset "friends" hanya untuk teman pemilik
    public function view(User $user, Cassette $cassette): bool
    {
        if ($user->id === $cassette->user_id || $cassette->visibility === 'public') {
            return true;
        }

        return $cassette->visibility === 'friends'
            && $user->isFriendWith($cassette->user);
    }

    // Boleh update jika pemilik
    public function update(User $user, Cassette $cassette): bool
    {
        return $user->id === $cassette->user_id;
    }

    // Boleh delete jika pemilik
    public function delete(User $user, Cassette $cassette): bool
    {
        return $user->id === $cassette->user_id;
    }
}