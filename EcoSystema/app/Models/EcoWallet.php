<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EcoWallet extends Model
{
    protected $fillable = [
        'user_id',
        'eco_coins',
        'balance',
    ];

    protected function casts(): array
    {
        return [
            'eco_coins' => 'decimal:2',
            'balance' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(EcoTransaction::class, 'wallet_id')->latest('created_at');
    }
}
