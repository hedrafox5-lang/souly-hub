<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CouncilSession extends Model
{
    protected $table = 'council_sessions';

    protected $fillable = [
        'uuid',
        'topic',
        'mode',
        'assigned_accounts_json',
        'status',
        'synthesis_summary'
    ];

    protected $casts = [
        'assigned_accounts_json' => 'array'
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
