<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RelayFactoryLock extends Model
{
    protected $table = 'relay_factory_locks';

    protected $fillable = [
        'lock_key',
        'active_account',
        'relay_order',
        'status',
        'current_phase',
        'current_task_id',
        'last_heartbeat_at',
        'lock_expires_at',
        'cooldown_until',
        'last_git_commit'
    ];

    protected $casts = [
        'last_heartbeat_at' => 'datetime',
        'lock_expires_at' => 'datetime',
        'cooldown_until' => 'datetime'
    ];
}
