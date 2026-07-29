<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role?->name, ['Administrator', 'Operator', 'Viewer']);
    }

    public function view(User $user, User $model): bool
    {
        return in_array($user->role?->name, ['Administrator', 'Operator', 'Viewer']);
    }

    public function create(User $user): bool
    {
        return $user->role?->name === 'Administrator';
    }

    public function update(User $user, User $model): bool
    {
        return $user->role?->name === 'Administrator';
    }

    public function delete(User $user, User $model): bool
    {
        return $user->role?->name === 'Administrator';
    }

    public function assignRole(User $user): bool
    {
        return $user->role?->name === 'Administrator';
    }
}
