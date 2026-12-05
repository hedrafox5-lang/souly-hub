<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetaAdSnapshot extends Model
{
    protected $table = 'meta_ad_snapshots';

    protected $fillable = [
        'campaign_name',
        'ad_account_name',
        'spend',
        'impressions',
        'clicks',
        'messages_started',
        'cpl',
        'ai_verdict',
        'ai_recommendation',
        'captured_at'
    ];

    protected $casts = [
        'spend' => 'decimal:2',
        'cpl' => 'decimal:2',
        'captured_at' => 'datetime'
    ];
}
