<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\HealthPointCreditSchedule;
use App\Models\HealthPointTransaction;
use App\Models\HealthPointWithdrawal;
use App\Models\PackagePurchase;
use Illuminate\Support\Facades\DB;

/**
 * Health Point bookkeeping for one customer. The running balance is authoritative on
 * package_purchases (health_points_used / health_points_expired per purchase, FIFO by
 * purchase date); health_point_transactions is the display ledger ("Earned"/"Used" tabs).
 *
 * processDue() must run before reading a balance — it credits any monthly instalments
 * that have come due and expires any purchase whose grace period has passed. There is no
 * cron in this environment, so every read path (dashboard, balance, history) calls it first.
 */
class HealthPointService
{
    public function processDue(Customer $customer): void
    {
        DB::transaction(function () use ($customer) {
            $due = HealthPointCreditSchedule::whereHas('purchase', fn ($q) => $q->where('customer_id', $customer->id))
                ->where('credited', false)->where('scheduled_date', '<=', today())
                ->with('purchase.package')->get();

            foreach ($due as $row) {
                $row->update(['credited' => true, 'credited_at' => now()]);
                HealthPointTransaction::create([
                    'customer_id' => $customer->id, 'package_purchase_id' => $row->package_purchase_id, 'type' => 'credit',
                    'points' => $row->points,
                    'note' => "Month {$row->month_index}/{$row->purchase->duration_months} — {$row->purchase->package?->name}",
                ]);
            }

            $expiring = PackagePurchase::where('customer_id', $customer->id)
                ->whereNotNull('points_expire_at')->where('points_expire_at', '<', today())
                ->with(['creditSchedules', 'package'])->get();

            foreach ($expiring as $purchase) {
                $available = $purchase->available_points;
                if ($available <= 0) {
                    continue;
                }
                $purchase->increment('health_points_expired', $available);
                HealthPointTransaction::create([
                    'customer_id' => $customer->id, 'package_purchase_id' => $purchase->id, 'type' => 'expire',
                    'points' => $available, 'note' => "Expired — {$purchase->package?->name} ({$purchase->duration_label})",
                ]);
            }
        });
    }

    /** Points earned but not yet used/expired, minus whatever is tied up in a pending withdrawal request. */
    public function balance(Customer $customer): float
    {
        $this->processDue($customer);

        $available = $customer->purchases()->with('creditSchedules')->get()->sum(fn ($p) => $p->available_points);
        $reserved = HealthPointWithdrawal::where('customer_id', $customer->id)->where('status', 'pending')->sum('requested_points');

        return max(0, round($available - $reserved, 2));
    }

    /**
     * Consumes $points across the customer's purchases (oldest first), for a withdrawal that
     * has just been approved/paid. Throws if the balance genuinely isn't there.
     */
    public function debitForWithdrawal(Customer $customer, float $points, HealthPointWithdrawal $withdrawal): void
    {
        $this->processDue($customer);

        if ($points > $this->balance($customer) + $withdrawal->requested_points) {
            // balance() already excludes this withdrawal's own reservation, so add it back before comparing.
            throw new \RuntimeException('Not enough health points available for this amount.');
        }

        DB::transaction(function () use ($customer, $points, $withdrawal) {
            $remaining = $points;
            $purchases = $customer->purchases()->with('creditSchedules')
                ->where(function ($q) { $q->whereNull('points_expire_at')->orWhere('points_expire_at', '>=', today()); })
                ->orderBy('purchased_at')->get();

            foreach ($purchases as $purchase) {
                if ($remaining <= 0) {
                    break;
                }
                $take = min($purchase->available_points, $remaining);
                if ($take <= 0) {
                    continue;
                }
                $purchase->increment('health_points_used', $take);
                $remaining -= $take;
            }

            HealthPointTransaction::create([
                'customer_id' => $customer->id, 'health_point_withdrawal_id' => $withdrawal->id, 'type' => 'debit',
                'points' => $points, 'note' => 'Health point withdrawal #'.$withdrawal->id,
            ]);
        });
    }
}
