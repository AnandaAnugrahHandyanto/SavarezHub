<?php

namespace App\Services;

use App\Contracts\ServerRepositoryInterface;
use App\DTO\ServerData;
use Illuminate\Support\Collection;

class ServerService
{
    public function __construct(
        private ServerRepositoryInterface $repository
    ) {}

    public function findById(string $id): ?ServerData
    {
        return $this->repository->findById($id);
    }

    public function findAll(): Collection
    {
        return $this->repository->findAll();
    }

    public function create(ServerData $data): ServerData
    {
        return $this->repository->create($data);
    }

    public function update(ServerData $data): ?ServerData
    {
        return $this->repository->update($data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
