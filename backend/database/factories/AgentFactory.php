<?php

namespace Database\Factories;

use App\Models\Agent;
use App\Models\Server;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class AgentFactory extends Factory
{
    protected $model = Agent::class;

    public function definition(): array
    {
        return [
            'id' => (string) Str::uuid(),
            'server_id' => Server::factory(),
            'status' => 'offline',
            'last_heartbeat' => null,
        ];
    }
}
