<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CapabilityHealthStatus extends Model
{
    protected $table = 'capability_health_statuses';

    protected $fillable = [
        'scope_type',
        'code',
        'name',
        'binding_type',
        'status',
        'latency_ms',
        'last_ping_at',
        'last_error',
        'is_enabled'
    ];

    protected $casts = [
        'last_ping_at' => 'datetime',
        'is_enabled' => 'boolean'
    ];
}
