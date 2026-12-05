<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CallSession extends Model
{
    protected $table = 'call_sessions';

    protected $fillable = [
        'uuid',
        'device_id',
        'contact_id',
        'direction',
        'phone_number',
        'status',
        'ivr_tree_id',
        'current_node_id',
        'department_id',
        'dtmf_path_json',
        'audio_mode',
        'started_at',
        'answered_at',
        'ended_at',
        'duration_sec',
        'missed_recovery_sent'
    ];

    protected $casts = [
        'dtmf_path_json' => 'array',
        'started_at' => 'datetime',
        'answered_at' => 'datetime',
        'ended_at' => 'datetime',
        'missed_recovery_sent' => 'boolean'
    ];

    protected static function booted(): void
    {
        static::creating(function (self $model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function device()
    {
        return $this->belongsTo(MobileDevice::class, 'device_id');
    }

    public function contact()
    {
        return $this->belongsTo(Contact::class, 'contact_id');
    }

    public function ivrTree()
    {
        return $this->belongsTo(IvrTree::class, 'ivr_tree_id');
    }

    public function currentNode()
    {
        return $this->belongsTo(IvrNode::class, 'current_node_id');
    }

    public function department()
    {
        return $this->belongsTo(IvrDepartment::class, 'department_id');
    }
}
