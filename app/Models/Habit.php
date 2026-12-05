<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Habit extends Model
{
    protected $table = 'habits';

    protected $fillable = [
        'uuid',
        'title',
        'frequency',
        'target_count',
        'current_streak',
        'best_streak',
        'reminder_time',
        'is_active'
    ];

    protected $casts = [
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
