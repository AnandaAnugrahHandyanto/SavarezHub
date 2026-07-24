<?php

namespace App\Contracts;

use App\DTO\UserData;
use App\DTO\AuthenticatedUserData;
use Illuminate\Support\Collection;

interface UserRepositoryInterface
{
    public function findById(string $id): ?UserData;
    public function findAll(): Collection;
    public function create(UserData $data): UserData;
    public function update(UserData $data): ?UserData;
    public function delete(string $id): bool;
    
    // New method for authentication purposes
    public function findByEmail(string $email): ?AuthenticatedUserData;

    // New method for Sanctum token issuance
    public function issueToken(string $userId, string $tokenName): string;
}
