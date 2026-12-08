<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WasteSubmission extends Model
{
    protected $fillable = [
        'code',
        'user_id',
        'collection_point_id',
        'waste_category_id',
        'estimated_weight',
        'actual_weight',
        'coins_earned',
        'coins_rate_snapshot',
        'status',
        'user_notes',
        'staff_notes',
        'admin_notes',
        'proof_photo',
        'inspected_by',
        'approved_by',
        'received_at',
        'inspected_at',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'estimated_weight' => 'decimal:2',
            'actual_weight' => 'decimal:2',
            'coins_earned' => 'decimal:2',
            'coins_rate_snapshot' => 'decimal:2',
            'received_at' => 'datetime',
            'inspected_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public function scopeInspected(Builder $query): Builder
    {
        return $query->where('status', 'inspected');
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', 'approved');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function collectionPoint(): BelongsTo
    {
        return $this->belongsTo(WasteCollectionPoint::class, 'collection_point_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(WasteCategory::class, 'waste_category_id');
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspected_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
