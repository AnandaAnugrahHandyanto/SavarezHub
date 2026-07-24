<?php

namespace App\DTO;

use Illuminate\Contracts\Support\Arrayable;
use Carbon\CarbonInterface;

readonly class AgentData implements Arrayable
{
    public function __construct(
        public string $id,
        public string $server_id,
        public string $status,
        public ?CarbonInterface $last_heartbeat,
        public ?CarbonInterface $created_at,
        public ?CarbonInterface $updated_at,
    ) {}

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'server_id' => $this->server_id,
            'status' => $this->status,
            'last_heartbeat' => $this->last_heartbeat?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
