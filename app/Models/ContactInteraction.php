<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactInteraction extends Model
{
    protected $table = 'contact_interactions';

    protected $fillable = [
        'contact_id',
        'channel',
        'direction',
        'source_table',
        'source_id',
        'summary',
        'sentiment',
        'occurred_at'
    ];

    protected $casts = [
        'occurred_at' => 'datetime'
    ];

    public function contact()
    {
        return $this->belongsTo(Contact::class, 'contact_id');
    }
}
