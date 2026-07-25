<?php

namespace App\Http\Controllers;

use App\DTO\UserData;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function __construct(
        private UserService $userService
    ) {}

    public function index(Request $request)
    {
        $perPage = $request->query('per_page', 10);
        $search = $request->query('search');
        $sort = $request->query('sort', 'created_at');
        $order = $request->query('order', 'desc');
        $filters = $request->only(['verified', 'created_from', 'created_to']);

        $users = $this->userService->paginate((int)$perPage, $search, $sort, $order, $filters);
        return UserResource::collection($users);
    }

    public function show(string $id): UserResource|JsonResponse
    {
        $user = $this->userService->findById($id);
        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }
        return new UserResource($user);
    }

    public function store(StoreUserRequest $request)
    {
        $userData = new UserData(
            id: (string) Str::uuid(),
            name: $request->input('name'),
            email: $request->input('email'),
            password: $request->input('password'),
        );

        $newUser = $this->userService->create($userData);
        return new UserResource($newUser);
    }

    public function update(UpdateUserRequest $request, string $id)
    {
        $userData = new UserData(
            id: $id,
            name: $request->input('name'),
            email: $request->input('email'),
        );

        $updatedUser = $this->userService->update($userData);
        if (!$updatedUser) {
            return response()->json(['message' => 'User not found'], 404);
        }
        return new UserResource($updatedUser);
    }

    public function destroy(string $id): JsonResponse
    {
        $currentUser = Auth::user();

        if ($currentUser && $currentUser->id === $id) {
            return response()->json(['message' => 'You cannot delete yourself.'], 403);
        }

        $deleted = $this->userService->delete($id);
        if (!$deleted) {
            return response()->json(['message' => 'User not found'], 404);
        }
        return response()->json(['message' => 'User deleted successfully']);
    }
}
