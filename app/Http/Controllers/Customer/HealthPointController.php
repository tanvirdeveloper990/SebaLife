<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\HealthPointService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HealthPointController extends Controller
{
    public function __construct(private HealthPointService $service) {}

    public function show(Request $request): JsonResponse
    {
        $customer = Auth::guard('customer')->user();
        $balance = $this->service->balance($customer); // also credits/expires anything due

        $settings = Setting::current();

        return response()->json([
            'balance' => $balance,
            'point_value' => (float) $settings->health_point_value,
            'terms' => $settings->health_point_terms,
            'earned' => $customer->healthPointTransactions()->where('type', 'credit')->paginate(10, ['*'], 'earned_page'),
            'used' => $customer->healthPointTransactions()->whereIn('type', ['debit', 'expire'])->paginate(10, ['*'], 'used_page'),
        ]);
    }

    public function withdrawals(Request $request): JsonResponse
    {
        return response()->json(['withdrawals' => Auth::guard('customer')->user()->healthPointWithdrawals()->get()]);
    }

    public function requestWithdrawal(Request $request): JsonResponse
    {
        $customer = Auth::guard('customer')->user();
        $data = $request->validate([
            'points' => ['required', 'numeric', 'min:1'],
            'wallet_number' => ['required', 'string', 'max:30'],
            'bills' => ['required', 'array', 'min:1', 'max:2'],
            'bills.*' => ['image', 'max:4096'],
        ]);

        if ($data['points'] > $this->service->balance($customer)) {
            return response()->json(['message' => 'আপনার বর্তমান হেলথ পয়েন্টের চেয়ে বেশি পয়েন্ট উত্তোলনের অনুরোধ করা যাবে না।'], 422);
        }

        $paths = collect($request->file('bills'))->map(fn ($f) => $f->store('health-point-bills', 'public'))->all();

        $customer->healthPointWithdrawals()->create([
            'requested_points' => $data['points'], 'wallet_number' => $data['wallet_number'],
            'bill_files' => $paths, 'status' => 'pending',
        ]);

        return response()->json(['message' => 'Withdrawal request submitted.'], 201);
    }
}
