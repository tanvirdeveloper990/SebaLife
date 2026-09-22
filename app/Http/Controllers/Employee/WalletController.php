<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Services\EmployeeCommissionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    public function __construct(private EmployeeCommissionService $service) {}

    public function show(Request $request): JsonResponse
    {
        $employee = Auth::guard('employee')->user();

        return response()->json([
            'balance' => $this->service->balance($employee),
            'transactions' => $employee->commissionTransactions()->paginate(10),
            'withdrawals' => $employee->commissionWithdrawals()->get(),
        ]);
    }

    public function requestWithdrawal(Request $request): JsonResponse
    {
        $employee = Auth::guard('employee')->user();
        $data = $request->validate(['amount' => ['required', 'numeric', 'min:1'], 'wallet_number' => ['nullable', 'string', 'max:30']]);

        if ($data['amount'] > $this->service->balance($employee)) {
            return response()->json(['message' => 'You cannot request more than your available commission balance.'], 422);
        }

        $employee->commissionWithdrawals()->create([
            'amount' => $data['amount'], 'wallet_number' => ($data['wallet_number'] ?? null) ?: $employee->phone, 'status' => 'pending',
        ]);

        return response()->json(['message' => 'Withdrawal request submitted.'], 201);
    }
}
