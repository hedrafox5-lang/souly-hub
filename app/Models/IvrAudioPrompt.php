<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IvrAudioPrompt extends Model
{
    protected $table = 'ivr_audio_prompts';

    protected $fillable = [
        'title',
        'type',
        'file_path',
        'tts_text',
        'tts_lang',
        'duration_sec',
        'hash'
    ];

    protected $casts = [
        
    ];
}
