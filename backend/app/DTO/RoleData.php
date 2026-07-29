<?php

namespace App\DTO;

use Illuminate\Contracts\Support\Arrayable;

readonly class RoleData implements Arrayable
{
    public function __construct(
        public string $id,
        public string $name,
    ) {}

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
        ];
    }
}
