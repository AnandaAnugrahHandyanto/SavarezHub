<?php

namespace App\Services;

use App\Contracts\UserRepositoryInterface;
use App\DTO\AuthenticatedUserData;
use App\DTO\UserData;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\AuthenticationException;

class AuthService
{
    public function __construct(
        private UserRepositoryInterface $repository
    ) {}

    public function login(string $email, string $password): array
    {
        $authData = $this->repository->findByEmail($email);

        if (!$authData || !Hash::check($password, $authData->password_hash)) {
            throw new AuthenticationException('Invalid credentials');
        }

        $token = $this->repository->issueToken($authData->id, 'auth_token');
        $user = $this->repository->findById($authData->id);

        return [
            'user' => $user,
            'token' => $token
        ];
    }

    public function logout(\App\Models\User $user): void
    {
        $user->tokens()->delete();
    }

    public function getCurrentUser(string $id): ?UserData
    {
        return $this->repository->findById($id);
    }
}
