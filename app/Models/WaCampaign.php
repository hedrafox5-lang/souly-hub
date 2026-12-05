<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class WaCampaign extends Model
{
    protected $table = 'wa_campaigns';

    protected $fillable = [
        'uuid',
        'name',
        'template_text',
        'target_filter_json',
        'daily_limit',
        'delay_min_sec',
        'delay_max_sec',
        'sent_count',
        'replied_count',
        'status'
    ];

    protected $casts = [
        'target_filter_json' => 'array'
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
