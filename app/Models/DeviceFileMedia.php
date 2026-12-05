<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceFileMedia extends Model
{
    protected $table = 'device_files_media';

    protected $fillable = [
        'device_id',
        'remote_path',
        'cloud_path',
        'mime_type',
        'size_kb',
        'source_engine',
        'checksum_sha256'
    ];

    protected $casts = [
        
    ];

    public function device()
    {
        return $this->belongsTo(MobileDevice::class, 'device_id');
    }
}
