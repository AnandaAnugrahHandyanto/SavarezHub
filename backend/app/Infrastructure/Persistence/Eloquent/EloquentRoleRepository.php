<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Contracts\RoleRepositoryInterface;
use App\DTO\RoleData;
use App\Models\Role;
use Illuminate\Support\Collection;

class EloquentRoleRepository implements RoleRepositoryInterface
{
    public function findById(string $id): ?RoleData
    {
        $role = Role::find($id);
        if (!$role) return null;

        return new RoleData(id: $role->id, name: $role->name);
    }

    public function findAll(): Collection
    {
        return Role::all()->map(fn(Role $role) => new RoleData(
            id: $role->id,
            name: $role->name,
        ));
    }

    public function create(RoleData $data): RoleData
    {
        $role = Role::create([
            'name' => $data->name,
        ]);

        return new RoleData(id: $role->id, name: $role->name);
    }

    public function update(RoleData $data): ?RoleData
    {
        $role = Role::find($data->id);
        if (!$role) return null;

        $role->update(['name' => $data->name]);

        return new RoleData(id: $role->id, name: $role->name);
    }

    public function delete(string $id): bool
    {
        $role = Role::find($id);
        if (!$role) return false;

        return $role->delete();
    }

    public function findByName(string $name): ?RoleData
    {
        $role = Role::where('name', $name)->first();
        if (!$role) return null;

        return new RoleData(id: $role->id, name: $role->name);
    }
}
