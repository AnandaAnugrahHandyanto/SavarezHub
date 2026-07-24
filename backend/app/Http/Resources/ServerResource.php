<?php

namespace App\Http\Resources;

use App\DTO\ServerData;
use Illuminate\Http\Resources\Json\JsonResource;

class ServerResource extends JsonResource
{
    /**
     * @param ServerData $resource
     */
    public function toArray($request): array
    {
        return [
            'id' => (string) $this->id,
            'name' => (string) $this->name,
            'ip_address' => (string) $this->ip_address,
            'ssh_port' => (int) $this->ssh_port,
            'status' => (string) $this->status,
            'deleted_at' => $this->deleted_at ? $this->deleted_at->toISOString() : null,
            'created_at' => $this->created_at ? $this->created_at->toISOString() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->toISOString() : null,
        ];
    }
}
