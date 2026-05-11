<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Settlement extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'amount',
        'status',
        'processed_date',
        'uuid'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'processed_date' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */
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
