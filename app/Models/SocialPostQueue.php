<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SocialPostQueue extends Model
{
    protected $table = 'social_posts_queue';

    protected $fillable = [
        'uuid',
        'platform',
        'post_type',
        'caption',
        'media_paths_json',
        'scheduled_at',
        'published_at',
        'status',
        'metrics_json'
    ];

    protected $casts = [
        'media_paths_json' => 'array',
        'scheduled_at' => 'datetime',
        'published_at' => 'datetime',
        'metrics_json' => 'array'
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
