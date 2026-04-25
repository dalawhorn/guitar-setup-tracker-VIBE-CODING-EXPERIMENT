<?php

namespace App\Policies;

use App\Models\Setup;
use App\Models\User;

class SetupPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Setup $setup): bool
    {
        return $user->id === $setup->user_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Setup $setup): bool
    {
        return $user->id === $setup->user_id;
    }

    public function delete(User $user, Setup $setup): bool
    {
        return $user->id === $setup->user_id;
    }

    public function restore(User $user, Setup $setup): bool
    {
        return $user->id === $setup->user_id;
    }

    public function forceDelete(User $user, Setup $setup): bool
    {
        return $user->id === $setup->user_id;
    }
}
