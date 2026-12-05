<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class FinanceTransaction extends Model
{
    public $timestamps = false;
    protected $table = 'finance_transactions';

    protected $fillable = [
        'uuid',
        'sms_message_id',
        'type',
        'amount',
        'currency',
        'category',
        'counterparty',
        'wallet_or_bank',
        'balance_after',
        'occurred_at'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'occurred_at' => 'datetime'
    ];

    protected static function booted(): void
    {
        static::creating(function (self $model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function smsMessage()
    {
        return $this->belongsTo(SmsMessage::class, 'sms_message_id');
    }
}
