<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\EmployeeCommissionTransaction;
use App\Models\HealthPointCreditSchedule;
use App\Models\Package;
use App\Models\PackagePurchase;
use App\Models\Setting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Records a package purchase and, from it, derives:
 *  - the referring employee's cash commission (10% for a 1-month package, 20% otherwise — see Settings), and
 *  - the customer's Health Points (a % of the price, spread evenly across the package's months).
 * Both percentages and the point value live in Settings so they can be tuned without a deploy.
 */
class PurchaseService
{
    public function purchase(Customer $customer, Package $package, string $membershipType, int $durationMonths, float $amount, ?string $durationLabel = null, ?Carbon $purchasedAt = null): PackagePurchase
    {
        $settings = Setting::current();
        $purchasedAt ??= now();

        $commissionPercent = $durationMonths === 1 ? (float) $settings->commission_monthly_percent : (float) $settings->commission_other_percent;
        $commissionAmount = $customer->employee_id ? round($amount * $commissionPercent / 100, 2) : 0;

        $pointPercent = (float) $settings->health_point_percent;
        $pointValue = (float) $settings->health_point_value ?: 1;
        $pointsTotal = round(($amount * $pointPercent / 100) / $pointValue, 2);
        $pointsMonthly = $durationMonths > 0 ? round($pointsTotal / $durationMonths, 2) : $pointsTotal;

        $durationEndsAt = $purchasedAt->copy()->addMonthsNoOverflow($durationMonths)->toDateString();
        $pointsExpireAt = $purchasedAt->copy()->addMonthsNoOverflow($durationMonths)->addDays((int) $settings->health_point_expiry_days)->toDateString();

        return DB::transaction(function () use ($customer, $package, $membershipType, $durationMonths, $durationLabel, $amount, $purchasedAt, $commissionPercent, $commissionAmount, $pointPercent, $pointValue, $pointsTotal, $pointsMonthly, $durationEndsAt, $pointsExpireAt) {
            $purchase = PackagePurchase::create([
                'customer_id' => $customer->id, 'package_id' => $package->id, 'employee_id' => $customer->employee_id,
                'membership_type' => $membershipType, 'duration_months' => $durationMonths,
                'duration_label' => $durationLabel ?: "{$durationMonths} Month".($durationMonths > 1 ? 's' : ''),
                'amount' => $amount,
                'commission_percent' => $commissionPercent, 'commission_amount' => $commissionAmount,
                'health_point_percent' => $pointPercent, 'health_point_value' => $pointValue,
                'health_points_total' => $pointsTotal, 'health_points_monthly' => $pointsMonthly,
                'duration_ends_at' => $durationEndsAt, 'points_expire_at' => $pointsExpireAt,
                'purchased_at' => $purchasedAt,
            ]);

            // Monthly point schedule: the first slice is credited immediately, then one every month after.
            $remaining = $pointsTotal;
            for ($i = 1; $i <= $durationMonths; $i++) {
                $points = $i === $durationMonths ? $remaining : $pointsMonthly;
                $remaining -= $points;
                HealthPointCreditSchedule::create([
                    'package_purchase_id' => $purchase->id, 'month_index' => $i,
                    'scheduled_date' => $purchasedAt->copy()->addMonthsNoOverflow($i - 1)->toDateString(),
                    'points' => $points,
                ]);
            }

            $customer->update(['package_id' => $package->id]);

            if ($customer->employee_id && $commissionAmount > 0) {
                EmployeeCommissionTransaction::create([
                    'employee_id' => $customer->employee_id, 'package_purchase_id' => $purchase->id,
                    'type' => 'credit', 'amount' => $commissionAmount,
                    'note' => "{$commissionPercent}% commission — {$package->name} ({$purchase->duration_label}) for {$customer->name}",
                ]);
            }

            return $purchase;
        });
    }
}
