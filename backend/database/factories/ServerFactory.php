<?php

namespace Database\Factories;

use App\Models\Server;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ServerFactory extends Factory
{
    protected $model = Server::class;

    public function definition(): array
    {
        return [
            'id' => (string) Str::uuid(),
            'name' => fake()->domainName(),
            'ip_address' => fake()->ipv4(),
            'ssh_port' => 22,
            'status' => 'pending',
        ];
    }
}
