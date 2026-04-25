<?php

namespace App\Policies;

use App\Models\Guitar;
use App\Models\User;

class GuitarPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Guitar $guitar): bool
    {
        return $user->id === $guitar->user_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Guitar $guitar): bool
    {
        return $user->id === $guitar->user_id;
    }

    public function delete(User $user, Guitar $guitar): bool
    {
        return $user->id === $guitar->user_id;
    }

    public function restore(User $user, Guitar $guitar): bool
    {
        return $user->id === $guitar->user_id;
    }

    public function forceDelete(User $user, Guitar $guitar): bool
    {
        return $user->id === $guitar->user_id;
    }
}
