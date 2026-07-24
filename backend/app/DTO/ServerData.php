<?php

namespace App\DTO;

use Illuminate\Contracts\Support\Arrayable;
use Carbon\CarbonInterface;

readonly class ServerData implements Arrayable
{
    public function __construct(
        public string $id,
        public string $name,
        public string $ip_address,
        public int $ssh_port,
        public string $status,
        public ?CarbonInterface $deleted_at,
        public ?CarbonInterface $created_at,
        public ?CarbonInterface $updated_at,
    ) {}

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'ip_address' => $this->ip_address,
            'ssh_port' => $this->ssh_port,
            'status' => $this->status,
            'deleted_at' => $this->deleted_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
