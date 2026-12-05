<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AiAgent extends Model
{
    protected $table = 'ai_agents';

    protected $fillable = [
        'uuid',
        'code',
        'name',
        'role',
        'system_prompt',
        'model_provider',
        'allowed_engines_json',
        'allowed_modules_json',
        'api_endpoint_override',
        'is_active'
    ];

    protected $casts = [
        'allowed_engines_json' => 'array',
        'allowed_modules_json' => 'array',
        'is_active' => 'boolean'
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
