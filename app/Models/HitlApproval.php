<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class HitlApproval extends Model
{
    protected $table = 'hitl_approvals';

    protected $fillable = [
        'uuid',
        'source_type',
        'source_id',
        'title',
        'summary',
        'payload_json',
        'screenshot_path',
        'status',
        'decision_note',
        'decided_by',
        'expires_at',
        'decided_at'
    ];

    protected $casts = [
        'payload_json' => 'array',
        'expires_at' => 'datetime',
        'decided_at' => 'datetime'
    ];

    protected static function booted(): void
    {
        static::creating(function (self $model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function decidedBy()
    {
        return $this->belongsTo(User::class, 'decided_by');
    }
}
