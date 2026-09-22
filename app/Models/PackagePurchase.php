<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PackagePurchase extends Model
{
    protected $guarded = [];

    protected $appends = ['available_points'];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2', 'commission_percent' => 'decimal:2', 'commission_amount' => 'decimal:2',
            'health_point_percent' => 'decimal:2', 'health_point_value' => 'decimal:2',
            'health_points_total' => 'decimal:2', 'health_points_monthly' => 'decimal:2',
            'health_points_used' => 'decimal:2', 'health_points_expired' => 'decimal:2',
            'duration_ends_at' => 'date', 'points_expire_at' => 'date', 'purchased_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function creditSchedules(): HasMany
    {
        return $this->hasMany(HealthPointCreditSchedule::class)->orderBy('month_index');
    }

    /** Points credited so far minus what has been used or expired from this purchase. */
    public function getAvailablePointsAttribute(): float
    {
        $credited = (float) $this->creditSchedules()->where('credited', true)->sum('points');

        return max(0, $credited - (float) $this->health_points_used - (float) $this->health_points_expired);
    }
}
