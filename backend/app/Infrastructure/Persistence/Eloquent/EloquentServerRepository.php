<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Contracts\ServerRepositoryInterface;
use App\DTO\ServerData;
use App\Models\Server;
use Illuminate\Support\Collection;

class EloquentServerRepository implements ServerRepositoryInterface
{
    public function findById(string $id): ?ServerData
    {
        $server = Server::find($id);
        if (!$server) return null;

        return new ServerData(
            $server->id, $server->name, $server->ip_address, $server->ssh_port, $server->status, $server->deleted_at, $server->created_at, $server->updated_at
        );
    }

    public function findAll(): Collection
    {
        return Server::all()->map(fn($s) => new ServerData(
            $s->id, $s->name, $s->ip_address, $s->ssh_port, $s->status, $s->deleted_at, $s->created_at, $s->updated_at
        ));
    }

    public function create(ServerData $data): ServerData
    {
        $server = new Server();
        $server->id = $data->id;
        $server->name = $data->name;
        $server->ip_address = $data->ip_address;
        $server->ssh_port = $data->ssh_port;
        $server->status = $data->status;
        $server->save();

        return new ServerData(
            $server->id, $server->name, $server->ip_address, $server->ssh_port, $server->status, $server->deleted_at, $server->created_at, $server->updated_at
        );
    }

    public function update(ServerData $data): ?ServerData
    {
        $server = Server::find($data->id);
        if (!$server) return null;

        $server->name = $data->name;
        $server->ip_address = $data->ip_address;
        $server->ssh_port = $data->ssh_port;
        $server->status = $data->status;
        $server->save();

        return new ServerData(
            $server->id, $server->name, $server->ip_address, $server->ssh_port, $server->status, $server->deleted_at, $server->created_at, $server->updated_at
        );
    }

    public function delete(string $id): bool
    {
        $server = Server::find($id);
        return $server ? $server->delete() : false;
    }
}
