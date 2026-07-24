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
        $user = new User();
        $user->id = $data->id;
        $user->name = $data->name;
        $user->email = $data->email;
        // NOTE: UserData DTO saat ini tidak menyediakan field 'password'. 
        // Implementasi create() untuk User memerlukan field password untuk persistensi.
        $user->save();
        
        return new UserData(
            $user->id, $user->name, $user->email, $user->email_verified_at, $user->created_at, $user->updated_at
        );
    }

    public function update(UserData $data): ?UserData
    {
        $user = User::find($data->id);
        if (!$user) return null;

        $user->name = $data->name;
        $user->email = $data->email;
        $user->save();

        return new UserData(
            $user->id, $user->name, $user->email, $user->email_verified_at, $user->created_at, $user->updated_at
        );
    }

    public function delete(string $id): bool
    {
        $user = User::find($id);
        return $user ? $user->delete() : false;
    }
}
