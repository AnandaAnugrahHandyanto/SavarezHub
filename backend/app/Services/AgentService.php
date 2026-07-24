<?php

namespace App\Services;

use App\Contracts\AgentRepositoryInterface;
use App\DTO\AgentData;
use Illuminate\Support\Collection;

class AgentService
{
    public function __construct(
        private AgentRepositoryInterface $repository
    ) {}

    public function findById(string $id): ?AgentData
    {
        return $this->repository->findById($id);
    }

    public function findAll(): Collection
    {
        return $this->repository->findAll();
    }

    public function create(AgentData $data): AgentData
    {
        return $this->repository->create($data);
    }

    public function update(AgentData $data): ?AgentData
    {
        return $this->repository->update($data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
