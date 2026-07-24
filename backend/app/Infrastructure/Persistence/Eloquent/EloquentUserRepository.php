<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Contracts\UserRepositoryInterface;
use App\DTO\UserData;
use App\Models\User;
use Illuminate\Support\Collection;

class EloquentUserRepository implements UserRepositoryInterface
{
    public function findById(string $id): ?UserData
    {
        $user = User::find($id);
        if (!$user) return null;

        return new UserData(
            $user->id, $user->name, $user->email, $user->email_verified_at, $user->created_at, $user->updated_at
        );
    }

    public function findAll(): Collection
    {
        return User::all()->map(fn($user) => new UserData(
            $user->id, $user->name, $user->email, $user->email_verified_at, $user->created_at, $user->updated_at
        ));
    }

    public function create(UserData $data): UserData
    {
        $user = User::create($data->toArray());
        return new UserData(
            $user->id, $user->name, $user->email, $user->email_verified_at, $user->created_at, $user->updated_at
        );
    }

    public function update(UserData $data): UserData
    {
        $user = User::findOrFail($data->id);
        $user->update($data->toArray());
        return new UserData(
            $user->id, $user->name, $user->email, $user->email_verified_at, $user->created_at, $user->updated_at
        );
    }

    public function delete(string $id): bool
    {
        return (bool) User::destroy($id);
    }
}
