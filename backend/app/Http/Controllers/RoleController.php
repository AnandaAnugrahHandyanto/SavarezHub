<?php

namespace App\Http\Controllers;

use App\Http\Resources\RoleResource;
use App\Services\RoleService;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use Illuminate\Http\JsonResponse;

class RoleController extends Controller
{
    public function __construct(
        private RoleService $roleService
    ) {}

    public function index()
    {
        $roles = $this->roleService->findAll();
        return RoleResource::collection($roles);
    }

    public function store(StoreRoleRequest $request)
    {
        $role = $this->roleService->create($request->validated());
        return new RoleResource($role);
    }

    public function show(string $id)
    {
        $role = $this->roleService->findById($id);
        if (!$role) {
            return response()->json(['message' => 'Role not found'], 404);
        }
        return new RoleResource($role);
    }

    public function update(UpdateRoleRequest $request, string $id)
    {
        $role = $this->roleService->update($id, $request->validated());
        if (!$role) {
            return response()->json(['message' => 'Role not found'], 404);
        }
        return new RoleResource($role);
    }

    public function destroy(string $id): JsonResponse
    {
        $deleted = $this->roleService->delete($id);
        if (!$deleted) {
            return response()->json(['message' => 'Role not found'], 404);
        }
        return response()->json(['message' => 'Role deleted successfully']);
    }
}
