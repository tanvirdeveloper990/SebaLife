<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Employee extends Authenticatable
{
    protected $fillable = ['employee_code', 'name', 'email', 'phone', 'password', 'is_active'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'is_active' => 'boolean'];
    }

    protected static function booted(): void
    {
        // EMP0001-style code, used by customers as the "reference" when they register.
        static::created(function (self $e) {
            $e->forceFill(['employee_code' => 'EMP'.str_pad((string) $e->id, 4, '0', STR_PAD_LEFT)])->saveQuietly();
        });
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(PackagePurchase::class);
    }

    public function commissionTransactions(): HasMany
    {
        return $this->hasMany(EmployeeCommissionTransaction::class)->latest();
    }

    public function commissionWithdrawals(): HasMany
    {
        return $this->hasMany(EmployeeCommissionWithdrawal::class)->latest();
    }

    public function payload(): array
    {
        return $this->only(['id', 'name', 'email', 'phone', 'employee_code']);
    }
}
