<?php

namespace App\Policies;

use App\Models\User;

class RolePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role?->name === 'Administrator';
    }

    public function view(User $user): bool
    {
        return $user->role?->name === 'Administrator';
    }

    public function create(User $user): bool
    {
        return $user->role?->name === 'Administrator';
    }

    public function update(User $user): bool
    {
        return $user->role?->name === 'Administrator';
    }

    public function delete(User $user): bool
    {
        return $user->role?->name === 'Administrator';
    }
}
