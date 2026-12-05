<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmsMessage extends Model
{
    protected $table = 'sms_messages';

    protected $fillable = [
        'device_id',
        'contact_id',
        'direction',
        'phone_number',
        'body',
        'is_otp',
        'otp_code',
        'otp_routed_to',
        'is_financial',
        'parsed_finance_json',
        'received_at'
    ];

    protected $casts = [
        'is_otp' => 'boolean',
        'is_financial' => 'boolean',
        'parsed_finance_json' => 'array',
        'received_at' => 'datetime'
    ];

    public function device()
    {
        return $this->belongsTo(MobileDevice::class, 'device_id');
    }

    public function contact()
    {
        return $this->belongsTo(Contact::class, 'contact_id');
    }
}
