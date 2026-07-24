<?php

namespace App\Contracts;

use App\DTO\AgentData;

interface AgentRepositoryInterface
{
    public function findById(string $id): ?AgentData;
    public function findAll(): array;
    public function create(AgentData $data): AgentData;
    public function update(string $id, AgentData $data): AgentData;
    public function delete(string $id): bool;
}
