<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactIdentity extends Model
{
    protected $table = 'contact_identities';

    protected $fillable = [
        'contact_id',
        'channel',
        'identifier_value',
        'is_primary',
        'verified_at'
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'verified_at' => 'datetime'
    ];

    public function contact()
    {
        return $this->belongsTo(Contact::class, 'contact_id');
    }
}
