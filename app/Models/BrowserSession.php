<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BrowserSession extends Model
{
    protected $table = 'browser_sessions';

    protected $fillable = [
        'device_id',
        'name',
        'domain',
        'cookies_encrypted',
        'user_agent',
        'last_verified_at',
        'status'
    ];

    protected $casts = [
        'last_verified_at' => 'datetime'
    ];

    public function device()
    {
        return $this->belongsTo(MobileDevice::class, 'device_id');
    }
}
