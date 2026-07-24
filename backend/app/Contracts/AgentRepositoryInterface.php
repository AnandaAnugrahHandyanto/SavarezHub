<?php

namespace App\Contracts;

use App\DTO\AgentData;
use Illuminate\Support\Collection;

interface AgentRepositoryInterface
{
    public function findById(string $id): ?AgentData;
    public function findAll(): Collection;
    public function create(AgentData $data): AgentData;
    public function update(AgentData $data): ?AgentData;
    public function delete(string $id): bool;
}
