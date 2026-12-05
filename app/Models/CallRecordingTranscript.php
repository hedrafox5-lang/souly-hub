<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CallRecordingTranscript extends Model
{
    protected $table = 'call_recordings_transcripts';

    protected $fillable = [
        'call_session_id',
        'storage_path',
        'file_size_kb',
        'duration_sec',
        'transcript_text',
        'ai_summary',
        'sentiment',
        'extracted_tasks_json',
        'transcription_status'
    ];

    protected $casts = [
        'extracted_tasks_json' => 'array'
    ];

    public function callSession()
    {
        return $this->belongsTo(CallSession::class, 'call_session_id');
    }
}
