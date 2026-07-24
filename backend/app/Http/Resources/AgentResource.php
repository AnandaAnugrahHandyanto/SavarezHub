<?php

namespace App\Http\Resources;

use App\DTO\AgentData;
use Illuminate\Http\Resources\Json\JsonResource;

class AgentResource extends JsonResource
{
    /**
     * @param AgentData $resource
     */
    public function toArray($request): array
    {
        return [
            'id' => (string) $this->id,
            'server_id' => (string) $this->server_id,
            'status' => (string) $this->status,
            'last_heartbeat' => $this->last_heartbeat ? $this->last_heartbeat->toISOString() : null,
            'created_at' => $this->created_at ? $this->created_at->toISOString() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->toISOString() : null,
        ];
    }
}
