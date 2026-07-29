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
        $user = $this->repository->findByEmailWithRole($email);

        if (!$user || !Hash::check($password, \App\Models\User::where('email', $email)->first()->password)) {
            throw new \Illuminate\Auth\AuthenticationException('Invalid credentials');
        }

        $token = $this->repository->issueToken($user->id, 'auth_token');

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
