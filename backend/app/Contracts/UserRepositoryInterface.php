<?php

namespace App\Contracts;

use App\DTO\UserData;
use Illuminate\Support\Collection;

interface UserRepositoryInterface
{
    public function findById(string $id): ?UserData;
    public function findAll(): Collection;
    public function create(UserData $data): UserData;
    public function update(UserData $data): ?UserData;
    public function delete(string $id): bool;
}
