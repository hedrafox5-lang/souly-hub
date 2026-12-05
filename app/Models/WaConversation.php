<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaConversation extends Model
{
    protected $table = 'wa_conversations';

    protected $fillable = [
        'jid',
        'contact_id',
        'title',
        'is_group',
        'auto_reply_mode',
        'assigned_agent_id',
        'unread_count',
        'last_message_at'
    ];

    protected $casts = [
        'is_group' => 'boolean',
        'last_message_at' => 'datetime'
    ];

    public function contact()
    {
        return $this->belongsTo(Contact::class, 'contact_id');
    }

    public function assignedAgent()
    {
        return $this->belongsTo(AiAgent::class, 'assigned_agent_id');
    }
}
