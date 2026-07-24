<?php

namespace App\Models;

use App\Models\Agent;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Server extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    public $incrementing = false;
    protected $keyType = 'string';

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
