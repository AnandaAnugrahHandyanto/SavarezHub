<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Contracts\AgentRepositoryInterface;
use App\DTO\AgentData;
use App\Models\Agent;
use Illuminate\Support\Collection;

class EloquentAgentRepository implements AgentRepositoryInterface
{
    public function findById(string $id): ?AgentData
    {
        $agent = Agent::find($id);
        if (!$agent) return null;

        return new AgentData(
            $agent->id, $agent->server_id, $agent->status, $agent->last_heartbeat, $agent->created_at, $agent->updated_at
        );
    }

    public function findAll(): Collection
    {
        return Agent::all()->map(fn($a) => new AgentData(
            $a->id, $a->server_id, $a->status, $a->last_heartbeat, $a->created_at, $a->updated_at
        ));
    }

    public function create(AgentData $data): AgentData
    {
        $agent = new Agent();
        $agent->id = $data->id;
        $agent->server_id = $data->server_id;
        $agent->status = $data->status;
        $agent->last_heartbeat = $data->last_heartbeat;
        $agent->save();

        return new AgentData(
            $agent->id, $agent->server_id, $agent->status, $agent->last_heartbeat, $agent->created_at, $agent->updated_at
        );
    }

    public function update(AgentData $data): ?AgentData
    {
        $agent = Agent::find($data->id);
        if (!$agent) return null;

        $agent->server_id = $data->server_id;
        $agent->status = $data->status;
        $agent->last_heartbeat = $data->last_heartbeat;
        $agent->save();

        return new AgentData(
            $agent->id, $agent->server_id, $agent->status, $agent->last_heartbeat, $agent->created_at, $agent->updated_at
        );
    }

    public function delete(string $id): bool
    {
        $agent = Agent::find($id);
        return $agent ? $agent->delete() : false;
    }
}
