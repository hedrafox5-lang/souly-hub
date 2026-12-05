<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RuleExecution extends Model
{
    protected $table = 'rule_executions';

    protected $fillable = [
        'rule_id',
        'event_payload_json',
        'matched',
        'hitl_approval_id',
        'actions_result_json',
        'status',
        'duration_ms',
        'executed_at'
    ];

    protected $casts = [
        'event_payload_json' => 'array',
        'matched' => 'boolean',
        'actions_result_json' => 'array',
        'executed_at' => 'datetime'
    ];

    public function rule()
    {
        return $this->belongsTo(AutomationRule::class, 'rule_id');
    }

    public function hitlApproval()
    {
        return $this->belongsTo(HitlApproval::class, 'hitl_approval_id');
    }
}
