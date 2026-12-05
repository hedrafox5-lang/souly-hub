<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CapturedNotification extends Model
{
    protected $table = 'captured_notifications';

    protected $fillable = [
        'device_id',
        'package_name',
        'app_name',
        'title',
        'body',
        'is_deleted_by_sender',
        'can_remote_reply',
        'notification_key',
        'actions_json',
        'rule_processed',
        'captured_at'
    ];

    protected $casts = [
        'is_deleted_by_sender' => 'boolean',
        'can_remote_reply' => 'boolean',
        'actions_json' => 'array',
        'rule_processed' => 'boolean',
        'captured_at' => 'datetime'
    ];

    public function device()
    {
        return $this->belongsTo(MobileDevice::class, 'device_id');
    }
}
