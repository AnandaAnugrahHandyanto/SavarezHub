<?php

namespace App\Contracts;

use App\DTO\UserData;
use App\DTO\AuthenticatedUserData;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface UserRepositoryInterface
{
    public function findById(string $id): ?UserData;
    public function paginate(int $perPage = 10, ?string $search = null, ?string $sort = 'created_at', ?string $order = 'desc', array $filters = []): \Illuminate\Contracts\Pagination\LengthAwarePaginator;
    public function create(UserData $data): UserData;
    public function update(UserData $data): ?UserData;
    public function delete(string $id): bool;
    
    // New method for authentication purposes
    public function findByEmail(string $email): ?AuthenticatedUserData;
    public function findByEmailWithRole(string $email): ?UserData;

    // New method for Sanctum token issuance
    public function issueToken(string $userId, string $tokenName): string;
}
