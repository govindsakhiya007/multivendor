<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Refund extends Model
{
    protected $fillable = [
        'order_id',
        'refund_amount',
        'status',
        'uuid',
    ];

    protected $casts = [
        'refund_amount' => 'decimal:2'
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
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