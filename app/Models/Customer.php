<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Customer extends Authenticatable
{
    protected $fillable = [
        'card_number', 'name', 'first_name', 'last_name', 'email', 'phone', 'password',
        'date_of_birth', 'age', 'id_type', 'id_number', 'gender', 'district', 'thana', 'customer_address',
        'employee_id', 'package_id', 'is_active',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $appends = ['membership_name'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'is_active' => 'boolean', 'date_of_birth' => 'date'];
    }

    protected static function booted(): void
    {
        // Every customer gets an ID card number as soon as the account exists.
        static::created(function (self $c) {
            $c->forceFill(['card_number' => 'SL'.str_pad((string) $c->id, 8, '0', STR_PAD_LEFT)])->saveQuietly();
        });

        // The single "name" field (used on the ID card, admin lists, etc.) is derived
        // from first/last name whenever those are given.
        static::saving(function (self $c) {
            if ($c->first_name) {
                $c->name = trim($c->first_name.' '.$c->last_name);
            }
        });
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function nominees(): HasMany
    {
        return $this->hasMany(CustomerNominee::class)->orderBy('sort_order');
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(PackagePurchase::class)->orderBy('purchased_at');
    }

    public function healthPointTransactions(): HasMany
    {
        return $this->hasMany(HealthPointTransaction::class)->latest();
    }

    public function healthPointWithdrawals(): HasMany
    {
        return $this->hasMany(HealthPointWithdrawal::class)->latest();
    }

    public function getMembershipNameAttribute(): string
    {
        return $this->package?->name ?? 'General Member';
    }

    public function payload(): array
    {
        return $this->only(['id', 'name', 'email', 'phone', 'card_number', 'membership_name']);
    }
}
