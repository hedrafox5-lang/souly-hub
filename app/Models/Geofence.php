<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Geofence extends Model
{
    protected $table = 'geofences';

    protected $fillable = [
        'device_id',
        'name',
        'latitude',
        'longitude',
        'radius_meters',
        'current_state',
        'last_triggered_at',
        'is_active'
    ];

    protected $casts = [
        'latitude' => 'decimal:2',
        'longitude' => 'decimal:2',
        'last_triggered_at' => 'datetime',
        'is_active' => 'boolean'
    ];

    public function device()
    {
        return $this->belongsTo(MobileDevice::class, 'device_id');
    }
}
