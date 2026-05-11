<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Transaction extends Model
{
    protected $fillable = [
        'wallet_id',
        'amount',
        'type',
        'status',         // 'pending', 'completed', 'reversed'
        'reference_id',   // Order ID or Refund ID
        'reference_type', // 'payout', 'commission', 'refund', 'withdrawal'
        'uuid' // Prevents duplicate processing
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Boot
    |--------------------------------------------------------------------------
    */
    protected static function booted(): void
    {
        static::creating(function($model) {
            if (empty($model->reference_uuid) || !Str::isUuid($model->reference_uuid)) {
                $model->uuid = (string) Str::orderedUuid();
            }
        });
    }
}
