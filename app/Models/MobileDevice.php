<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class MobileDevice extends Model
{
    protected $table = 'mobile_devices';

    protected $fillable = [
        'uuid',
        'name',
        'model',
        'android_version',
        'api_level',
        'api_token_hash',
        'battery_pct',
        'is_charging',
        'ram_free_mb',
        'storage_free_mb',
        'wifi_ssid',
        'ip_address',
        'last_heartbeat_at',
        'status'
    ];

    protected $casts = [
        'is_charging' => 'boolean',
        'last_heartbeat_at' => 'datetime'
    ];

    protected static function booted(): void
    {
        static::creating(function (self $model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }
}
