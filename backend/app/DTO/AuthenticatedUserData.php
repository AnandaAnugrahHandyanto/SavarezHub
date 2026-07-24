<?php

namespace App\DTO;

use Illuminate\Contracts\Support\Arrayable;

readonly class AuthenticatedUserData implements Arrayable
{
    public function __construct(
        public string $id,
        public string $email,
        public string $password_hash,
    ) {}

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'email' => $this->email,
            'password_hash' => $this->password_hash,
        ];
    }
}
