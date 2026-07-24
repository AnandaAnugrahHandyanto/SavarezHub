<?php

namespace App\Contracts;

use App\DTO\ServerData;
use Illuminate\Support\Collection;

interface ServerRepositoryInterface
{
    public function findById(string $id): ?ServerData;
    public function findAll(): Collection;
    public function create(ServerData $data): ServerData;
    public function update(ServerData $data): ?ServerData;
    public function delete(string $id): bool;
}
