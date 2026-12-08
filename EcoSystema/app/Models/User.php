<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'collection_point_id',
        'avatar',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    public function collectionPoint(): BelongsTo
    {
        return $this->belongsTo(WasteCollectionPoint::class, 'collection_point_id');
    }

    public function wallet(): HasOne
    {
        return $this->hasOne(EcoWallet::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(WasteSubmission::class);
    }

    public function inspectedSubmissions(): HasMany
    {
        return $this->hasMany(WasteSubmission::class, 'inspected_by');
    }

    public function approvedSubmissions(): HasMany
    {
        return $this->hasMany(WasteSubmission::class, 'approved_by');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(WasteReport::class);
    }

    public function assignedReports(): HasMany
    {
        return $this->hasMany(WasteReport::class, 'assigned_staff_id');
    }

    public function withdrawals(): HasMany
    {
        return $this->hasMany(WithdrawalRequest::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'seller_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'buyer_id');
    }
}
