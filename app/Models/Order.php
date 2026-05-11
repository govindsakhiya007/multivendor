<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'customer_id',
        'vendor_id',
        'agent_id', 
        'total_amount',
        'status',
        'is_settled',
        'paid_at',
        'completed_at',
        'uuid'
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'is_settled' => 'boolean',
        'paid_at' => 'datetime',
        'completed_at' => 'datetime'
    ];

    // Relationships
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
    
    public function transactions() {
        return $this->hasMany(Transaction::class);
    }

    public function commission()
    {
        return $this->hasOne(Commission::class);
    }

    public function refunds()
    {
        return $this->hasMany(Refund::class);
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
