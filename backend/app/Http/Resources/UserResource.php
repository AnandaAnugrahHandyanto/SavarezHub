<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * @param mixed $resource
     */
    public function toArray($request): array
    {
        $isModel = $this->resource instanceof \App\Models\User;

        return [
            'id' => (string) $this->id,
            'name' => (string) $this->name,
            'email' => (string) $this->email,
            'email_verified_at' => $isModel
                ? ($this->email_verified_at?->toIso8601String())
                : $this->email_verified_at,
            'role_id' => $this->role_id ? (string) $this->role_id : null,
            'role' => $isModel
                ? ($this->relationLoaded('role') && $this->role ? [
                    'id' => (string) $this->role->id,
                    'name' => $this->role->name,
                ] : null)
                : $this->role,
            'created_at' => $isModel
                ? ($this->created_at?->toIso8601String())
                : $this->created_at,
            'updated_at' => $isModel
                ? ($this->updated_at?->toIso8601String())
                : $this->updated_at,
        ];
    }
}
