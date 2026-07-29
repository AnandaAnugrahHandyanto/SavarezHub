<?php

namespace App\Contracts;

use App\DTO\RoleData;
use Illuminate\Support\Collection;

interface RoleRepositoryInterface
{
    public function findById(string $id): ?RoleData;
    public function findAll(): Collection;
    public function create(RoleData $data): RoleData;
    public function update(RoleData $data): ?RoleData;
    public function delete(string $id): bool;
    public function findByName(string $name): ?RoleData;
}
