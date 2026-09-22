<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $employee = auth('employee')->user();
        $customers = $employee->customers();

        return response()->json([
            'stats' => [
                'customers' => (clone $customers)->count(),
                'active' => (clone $customers)->where('is_active', true)->count(),
                'this_month' => (clone $customers)->where('created_at', '>=', now()->startOfMonth())->count(),
            ],
            'employee_code' => $employee->employee_code,
            'latest' => $customers->latest()->take(5)->get(['id', 'name', 'phone', 'card_number', 'created_at']),
        ]);
    }
}
