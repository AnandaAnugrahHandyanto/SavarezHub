<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Contracts\DashboardRepositoryInterface;
use App\Models\User;
use App\Models\Server;
use App\Models\Agent;

class EloquentDashboardRepository implements DashboardRepositoryInterface
{
    public function getStatistics(): array
    {
        return [
            'total_users' => User::count(),
            'total_servers' => Server::count(),
            'total_agents' => Agent::count(),
            'online_agents' => Agent::where('status', 'online')->count(),
            'offline_agents' => Agent::where('status', 'offline')->count(),
        ];
    }
}
