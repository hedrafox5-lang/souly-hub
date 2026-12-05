<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Contact extends Model
{
    protected $table = 'contacts';

    protected $fillable = [
        'uuid',
        'full_name',
        'nickname',
        'company',
        'job_title',
        'category',
        'primary_phone',
        'email',
        'completeness_score',
        'tags_json',
        'notes',
        'last_interaction_at'
    ];

    protected $casts = [
        'tags_json' => 'array',
        'last_interaction_at' => 'datetime'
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
