<?php

namespace App\Services;

use App\Contracts\UserRepositoryInterface;
use App\DTO\UserData;
use Illuminate\Support\Collection;

class UserService
{
    public function __construct(
        private UserRepositoryInterface $repository
    ) {}

    public function findById(string $id): ?UserData
    {
        return $this->repository->findById($id);
    }

    public function findAll(): Collection
    {
        return $this->repository->findAll();
    }

    public function paginate(int $perPage = 10, ?string $search = null, ?string $sort = 'created_at', ?string $order = 'desc', array $filters = []): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $search, $sort, $order, $filters);
    }

    public function create(UserData $data): UserData
    {
        return $this->repository->create($data);
    }

    public function update(UserData $data): ?UserData
    {
        return $this->repository->update($data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
