<?php

namespace App\Contracts;

use App\DTO\UserData;

interface UserRepositoryInterface
{
    public function findById(string $id): ?UserData;
    public function findAll(): array;
    public function create(UserData $data): UserData;
    public function update(string $id, UserData $data): UserData;
    public function delete(string $id): bool;
}
