<?php

namespace App\Models\Domain\Servers;

use App\Models\Domain\Agents\Agent;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Server extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'name',
        'ip_address',
        'ssh_port',
        'status',
    ];

    protected $casts = [
        'ssh_port' => 'integer',
    ];

    public function agent(): HasOne
    {
        return $this->hasOne(Agent::class);
    }
}
