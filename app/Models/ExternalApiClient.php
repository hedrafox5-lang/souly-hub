<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ExternalApiClient extends Model
{
    protected $table = 'external_api_clients';

    protected $fillable = [
        'uuid',
        'name',
        'token_hash',
        'scopes_json',
        'rate_limit_per_min',
        'webhook_url',
        'webhook_secret_encrypted',
        'is_active',
        'last_used_at'
    ];

    protected $casts = [
        'scopes_json' => 'array',
        'is_active' => 'boolean',
        'last_used_at' => 'datetime'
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
