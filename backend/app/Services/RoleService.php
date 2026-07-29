<?php

namespace App\Services;

use App\Contracts\RoleRepositoryInterface;
use App\DTO\RoleData;
use Illuminate\Support\Collection;

class RoleService
{
    public function __construct(
        private RoleRepositoryInterface $repository
    ) {}

    public function findAll(): Collection
    {
        return $this->repository->findAll();
    }

    public function findById(string $id): ?RoleData
    {
        return $this->repository->findById($id);
    }

    public function findByName(string $name): ?RoleData
    {
        return $this->repository->findByName($name);
    }

    public function create(array $data): RoleData
    {
        $roleData = new RoleData(
            id: (string) \Illuminate\Support\Str::uuid(),
            name: $data['name'],
        );

        return $this->repository->create($roleData);
    }

    public function update(string $id, array $data): ?RoleData
    {
        $existing = $this->repository->findById($id);
        if (!$existing) return null;

        $roleData = new RoleData(
            id: $id,
            name: $data['name'],
        );

        return $this->repository->update($roleData);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
