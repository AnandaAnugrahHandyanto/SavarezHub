<?php

namespace App\Contracts;

use App\DTO\ServerData;

interface ServerRepositoryInterface
{
    public function findById(string $id): ?ServerData;
    public function findAll(): array;
    public function create(ServerData $data): ServerData;
    public function update(string $id, ServerData $data): ServerData;
    public function delete(string $id): bool;
}
