<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CoinPackage extends Model
{
    protected $fillable = [
        'name',
        'coin_amount',
        'price_amount',
        'currency',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'coin_amount' => 'integer',
            'price_amount' => 'integer',
        ];
    }

    public function paymentOrders(): HasMany
    {
        return $this->hasMany(PaymentOrder::class);
    }
}
