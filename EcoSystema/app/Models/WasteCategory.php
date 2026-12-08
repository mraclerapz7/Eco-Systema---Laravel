<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WasteCategory extends Model
{
    protected $fillable = [
        'name',
        'icon',
        'coins_per_kg',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'coins_per_kg' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(WasteSubmission::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(WasteReport::class);
    }
}
