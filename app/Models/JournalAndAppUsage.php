<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalAndAppUsage extends Model
{
    protected $table = 'journals_and_app_usage';

    protected $fillable = [
        'entry_type',
        'title',
        'content',
        'audio_path',
        'usage_json',
        'recorded_date'
    ];

    protected $casts = [
        'usage_json' => 'array'
    ];
}
