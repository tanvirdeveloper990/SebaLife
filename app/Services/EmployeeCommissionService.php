<?php

namespace App\Services;

use App\Models\Employee;

/**
 * An employee's commission balance is computed, not stored: total credited minus whatever
 * is already paid out or sitting in a pending withdrawal request (so the same taka can't be
 * requested twice while a request is awaiting the admin).
 */
class EmployeeCommissionService
{
    public function balance(Employee $employee): float
    {
        $credited = (float) $employee->commissionTransactions()->where('type', 'credit')->sum('amount');
        $reserved = (float) $employee->commissionWithdrawals()->whereIn('status', ['pending', 'paid'])->sum('amount');

        return max(0, round($credited - $reserved, 2));
    }
}
