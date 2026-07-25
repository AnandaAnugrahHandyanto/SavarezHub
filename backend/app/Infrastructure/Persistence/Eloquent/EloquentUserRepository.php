<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Contracts\UserRepositoryInterface;
use App\DTO\UserData;
use App\DTO\AuthenticatedUserData;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentUserRepository implements UserRepositoryInterface
{
    public function findById(string $id): ?UserData
    {
        $user = User::find($id);
        if (!$user) return null;

        return new UserData(
            id: $user->id,
            name: $user->name,
            email: $user->email,
            email_verified_at: $user->email_verified_at,
            created_at: $user->created_at,
            updated_at: $user->updated_at,
        );
    }

    public function paginate(int $perPage = 10, ?string $search = null, ?string $sort = 'created_at', ?string $order = 'desc', array $filters = []): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $allowedSortFields = ['name', 'email', 'created_at'];
        $sortField = in_array($sort, $allowedSortFields) ? $sort : 'created_at';
        $sortOrder = strtolower($order) === 'asc' ? 'asc' : 'desc';

        $query = User::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                  ->orWhere('email', 'ilike', "%{$search}%");
            });
        }

        // Apply filters
        if (isset($filters['verified'])) {
            if ($filters['verified'] == '1') {
                $query->whereNotNull('email_verified_at');
            } elseif ($filters['verified'] == '0') {
                $query->whereNull('email_verified_at');
            }
        }

        if (!empty($filters['created_from']) && strtotime($filters['created_from'])) {
            $query->whereDate('created_at', '>=', $filters['created_from']);
        }

        if (!empty($filters['created_to']) && strtotime($filters['created_to'])) {
            $query->whereDate('created_at', '<=', $filters['created_to']);
        }

        return $query->orderBy($sortField, $sortOrder)
                     ->paginate($perPage)
                     ->through(fn(User $user) => new UserData(
                        id: $user->id,
                        name: $user->name,
                        email: $user->email,
                        email_verified_at: $user->email_verified_at,
                        created_at: $user->created_at,
                        updated_at: $user->updated_at,
                     ));
    }

    public function create(UserData $data): UserData
    {
        $user = new User();
        $user->id = $data->id;
        $user->name = $data->name;
        $user->email = $data->email;
        if ($data->password) {
            $user->password = $data->password;
        }
        $user->save();
        
        return new UserData(
            id: $user->id,
            name: $user->name,
            email: $user->email,
            email_verified_at: $user->email_verified_at,
            created_at: $user->created_at,
            updated_at: $user->updated_at,
        );
    }

    public function update(UserData $data): ?UserData
    {
        $user = User::find($data->id);
        if (!$user) return null;

        $user->name = $data->name;
        $user->email = $data->email;
        if ($data->password) {
            $user->password = $data->password;
        }
        $user->save();

        return new UserData(
            id: $user->id,
            name: $user->name,
            email: $user->email,
            email_verified_at: $user->email_verified_at,
            created_at: $user->created_at,
            updated_at: $user->updated_at,
        );
    }

    public function delete(string $id): bool
    {
        $user = User::find($id);
        if (!$user) return false;

        return $user->delete();
    }

    public function findByEmail(string $email): ?AuthenticatedUserData
    {
        $user = User::where('email', $email)->first();
        if (!$user) return null;

        return new AuthenticatedUserData(
            id: $user->id,
            email: $user->email,
            password_hash: $user->password,
        );
    }

    public function issueToken(string $userId, string $tokenName): string
    {
        $user = User::find($userId);
        if (!$user) {
            throw new \RuntimeException('User not found for token issuance.');
        }
        return $user->createToken($tokenName)->plainTextToken;
    }
}
