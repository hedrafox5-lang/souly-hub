<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class IvrTree extends Model
{
    use SoftDeletes;
    protected $table = 'ivr_trees';

    protected $fillable = [
        'uuid',
        'name',
        'description',
        'is_default',
        'schedule_json',
        'vip_bypass_enabled',
        'fallback_action',
        'status'
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'schedule_json' => 'array',
        'vip_bypass_enabled' => 'boolean'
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
