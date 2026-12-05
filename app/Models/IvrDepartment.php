<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IvrDepartment extends Model
{
    protected $table = 'ivr_departments';

    protected $fillable = [
        'name',
        'code',
        'assigned_ai_agent_id',
        'forward_phone_number',
        'working_hours_json',
        'auto_whatsapp_template',
        'is_active'
    ];

    protected $casts = [
        'working_hours_json' => 'array',
        'is_active' => 'boolean'
    ];

    public function assignedAiAgent()
    {
        return $this->belongsTo(AiAgent::class, 'assigned_ai_agent_id');
    }
}
