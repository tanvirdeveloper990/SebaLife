<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\EmployeeCommissionWithdrawal;
use App\Models\HealthPointWithdrawal;
use App\Models\PackagePurchase;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $now = now();

        return response()->json([
            'stats' => [
                'customers' => Customer::count(),
                'active_customers' => Customer::where('is_active', true)->count(),
                'employees' => Employee::count(),
                'revenue_month' => (float) PackagePurchase::whereMonth('purchased_at', $now->month)->whereYear('purchased_at', $now->year)->sum('amount'),
                'revenue_total' => (float) PackagePurchase::sum('amount'),
                'pending_health_point_requests' => HealthPointWithdrawal::where('status', 'pending')->count(),
                'pending_commission_requests' => EmployeeCommissionWithdrawal::where('status', 'pending')->count(),
                'new_messages' => ContactMessage::where('is_read', false)->count(),
            ],
            'recent_purchases' => PackagePurchase::with([
                'customer:id,name,card_number',
                'package:id,name,theme',
                'employee:id,name,employee_code',
            ])->latest('purchased_at')->take(6)->get(),
        ]);
    }
}
