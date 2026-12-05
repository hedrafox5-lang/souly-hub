<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SalesDeal extends Model
{
    protected $table = 'sales_deals';

    protected $fillable = [
        'uuid',
        'contact_id',
        'product_id',
        'title',
        'stage',
        'amount',
        'currency',
        'next_followup_at',
        'closed_at'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'next_followup_at' => 'datetime',
        'closed_at' => 'datetime'
    ];

    protected static function booted(): void
    {
        static::creating(function (self $model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function contact()
    {
        return $this->belongsTo(Contact::class, 'contact_id');
    }

    public function product()
    {
        return $this->belongsTo(ProductService::class, 'product_id');
    }
}
