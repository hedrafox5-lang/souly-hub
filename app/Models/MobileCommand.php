<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class MobileCommand extends Model
{
    protected $table = 'mobile_commands';

    protected $fillable = [
        'uuid',
        'device_id',
        'engine_code',
        'module_code',
        'requested_by_type',
        'requested_by_id',
        'action',
        'payload_json',
        'priority',
        'status',
        'result_json',
        'screenshot_path',
        'dispatched_at',
        'completed_at'
    ];

    protected $casts = [
        'payload_json' => 'array',
        'result_json' => 'array',
        'dispatched_at' => 'datetime',
        'completed_at' => 'datetime'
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
}
