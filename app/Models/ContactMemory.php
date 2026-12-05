<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMemory extends Model
{
    protected $table = 'contact_memories';

    protected $fillable = [
        'contact_id',
        'memory_type',
        'content',
        'confidence_score',
        'due_at',
        'is_resolved'
    ];

    protected $casts = [
        'confidence_score' => 'decimal:2',
        'due_at' => 'datetime',
        'is_resolved' => 'boolean'
    ];

    public function contact()
    {
        return $this->belongsTo(Contact::class, 'contact_id');
    }
}
