<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AutomationRule extends Model
{
    protected $table = 'automation_rules';

    protected $fillable = [
        'uuid',
        'name',
        'description',
        'trigger_engine',
        'trigger_event',
        'conditions_json',
        'actions_json',
        'else_actions_json',
        'requires_hitl',
        'cooldown_seconds',
        'priority',
        'is_active',
        'last_triggered_at',
        'run_count'
    ];

    protected $casts = [
        'conditions_json' => 'array',
        'actions_json' => 'array',
        'else_actions_json' => 'array',
        'requires_hitl' => 'boolean',
        'is_active' => 'boolean',
        'last_triggered_at' => 'datetime'
    ];

    protected static function booted(): void
    {
        static::creating(function (self $model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function scopeMatchingEvent($query, string $engineCode, string $eventName)
    {
        return $query->where('is_active', true)
            ->where('trigger_engine', $engineCode)
            ->where('trigger_event', $eventName)
            ->orderByDesc('priority');
    }
}
