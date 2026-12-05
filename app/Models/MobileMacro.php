<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class MobileMacro extends Model
{
    protected $table = 'mobile_macros';

    protected $fillable = [
        'uuid',
        'name',
        'target_package',
        'description',
        'steps_json',
        'variables_schema_json',
        'is_active',
        'last_run_at',
        'success_count',
        'fail_count'
    ];

    protected $casts = [
        'steps_json' => 'array',
        'variables_schema_json' => 'array',
        'is_active' => 'boolean',
        'last_run_at' => 'datetime'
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
