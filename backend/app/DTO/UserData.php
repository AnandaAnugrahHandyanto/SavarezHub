<?php

namespace App\DTO;

use Illuminate\Contracts\Support\Arrayable;
use Carbon\CarbonInterface;

readonly class UserData implements Arrayable
{
    public function __construct(
        public string $id,
        public string $name,
        public string $email,
        public ?CarbonInterface $email_verified_at,
        public ?CarbonInterface $created_at,
        public ?CarbonInterface $updated_at,
    ) {}

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'email_verified_at' => $this->email_verified_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
