<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmployeeCommissionWithdrawal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Admin view of employee commissions: balances, and withdrawal requests to pay or reject. */
class CommissionController extends Controller
{
    public function employees(Request $request): JsonResponse
    {
        $employees = Employee::withSum(['commissionTransactions as credited' => fn ($q) => $q->where('type', 'credit')], 'amount')
            ->withSum(['commissionWithdrawals as reserved' => fn ($q) => $q->whereIn('status', ['pending', 'paid'])], 'amount')
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%$s%")->orWhere('employee_code', 'like', "%$s%"))
            ->orderBy('name')->paginate(10);

        $employees->getCollection()->transform(function ($e) {
            $e->balance = max(0, round((float) $e->credited - (float) $e->reserved, 2));

            return $e;
        });

        return response()->json($employees);
    }

    public function withdrawals(Request $request): JsonResponse
    {
        $withdrawals = EmployeeCommissionWithdrawal::with('employee:id,name,employee_code', 'processedBy:id,name')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()->paginate(10);

        return response()->json($withdrawals);
    }

    public function pay(Request $request, EmployeeCommissionWithdrawal $withdrawal): JsonResponse
    {
        if ($withdrawal->status !== 'pending') {
            return response()->json(['message' => 'This request was already processed.'], 422);
        }

        $data = $request->validate(['proof' => ['required', 'image', 'max:4096'], 'admin_note' => ['nullable', 'string', 'max:1000']]);

        $withdrawal->update([
            'status' => 'paid', 'proof_file' => $request->file('proof')->store('withdrawal-proofs', 'public'),
            'admin_note' => $data['admin_note'] ?? null, 'processed_by' => $request->user()->id, 'processed_at' => now(),
        ]);

        return response()->json(['message' => 'Marked as paid.']);
    }

    public function reject(Request $request, EmployeeCommissionWithdrawal $withdrawal): JsonResponse
    {
        if ($withdrawal->status !== 'pending') {
            return response()->json(['message' => 'This request was already processed.'], 422);
        }

        $data = $request->validate(['admin_note' => ['nullable', 'string', 'max:1000']]);
        $withdrawal->update(['status' => 'rejected', 'admin_note' => $data['admin_note'] ?? null, 'processed_by' => $request->user()->id, 'processed_at' => now()]);

        return response()->json(['message' => 'Request rejected.']);
    }
}
