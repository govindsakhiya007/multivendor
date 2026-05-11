<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Commission extends Model
{
    protected $fillable = [
        'order_id',
        'agent_id',
        'commission_rate',
        'commission_amount',
        'status',
        'uuid',
    ];

    protected $casts = [
        'commission_rate' => 'decimal:2',
        'commission_amount' => 'decimal:2'
    ];

    // Relationships
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id');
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
