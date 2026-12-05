<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaMessage extends Model
{
    protected $table = 'wa_messages';

    protected $fillable = [
        'conversation_id',
        'wa_message_id',
        'direction',
        'sender_name',
        'body',
        'media_path',
        'message_type',
        'delivery_status',
        'sent_at'
    ];

    protected $casts = [
        'sent_at' => 'datetime'
    ];

    public function conversation()
    {
        return $this->belongsTo(WaConversation::class, 'conversation_id');
    }
}
