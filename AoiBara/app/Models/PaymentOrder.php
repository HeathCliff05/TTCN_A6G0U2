<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PaymentOrder extends Model
{
    protected $fillable = [
        'user_id',
        'coin_package_id',
        'order_code',
        'package_name_snapshot',
        'coin_amount',
        'amount',
        'currency',
        'payment_provider',
        'provider_transaction_id',
        'status',
        'expires_at',
        'paid_at',
        'verified_at',
        'failure_reason',
    ];

    protected function casts(): array
    {
        return [
            'coin_amount' => 'integer',
            'amount' => 'integer',
            'expires_at' => 'datetime',
            'paid_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function coinPackage(): BelongsTo
    {
        return $this->belongsTo(CoinPackage::class);
    }

    public function coinTransaction(): HasOne
    {
        return $this->hasOne(CoinTransaction::class);
    }
}
