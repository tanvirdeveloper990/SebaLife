<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HealthPointWithdrawal;
use App\Models\PackagePurchase;
use App\Services\HealthPointService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Admin view of customers' Health Point withdrawal requests — pay (with proof) or reject. */
class HealthPointController extends Controller
{
    public function __construct(private HealthPointService $service) {}

    public function index(Request $request): JsonResponse
    {
        $withdrawals = HealthPointWithdrawal::with('customer:id,name,card_number,phone', 'processedBy:id,name')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()->paginate(10);

        return response()->json($withdrawals);
    }

    /** Admin may pay a different point amount than was requested — never more than the customer actually has. */
    public function pay(Request $request, HealthPointWithdrawal $withdrawal): JsonResponse
    {
        if ($withdrawal->status !== 'pending') {
            return response()->json(['message' => 'This request was already processed.'], 422);
        }

        $data = $request->validate([
            'proof' => ['required', 'image', 'max:4096'],
            'approved_points' => ['nullable', 'numeric', 'min:0.01'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);
        $points = (float) ($data['approved_points'] ?? $withdrawal->requested_points);

        try {
            $this->service->debitForWithdrawal($withdrawal->customer, $points, $withdrawal);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $withdrawal->update([
            'status' => 'paid', 'approved_points' => $points,
            'proof_file' => $request->file('proof')->store('withdrawal-proofs', 'public'),
            'admin_note' => $data['admin_note'] ?? null, 'processed_by' => $request->user()->id, 'processed_at' => now(),
        ]);

        return response()->json(['message' => 'Marked as paid.']);
    }

    public function reject(Request $request, HealthPointWithdrawal $withdrawal): JsonResponse
    {
        if ($withdrawal->status !== 'pending') {
            return response()->json(['message' => 'This request was already processed.'], 422);
        }

        $data = $request->validate(['admin_note' => ['nullable', 'string', 'max:1000']]);
        $withdrawal->update(['status' => 'rejected', 'admin_note' => $data['admin_note'] ?? null, 'processed_by' => $request->user()->id, 'processed_at' => now()]);

        return response()->json(['message' => 'Request rejected.']);
    }

    /** Extend how long a purchase's points stay valid. */
    public function extendExpiry(Request $request, int $purchaseId): JsonResponse
    {
        $data = $request->validate(['points_expire_at' => ['required', 'date', 'after:today']]);
        $purchase = PackagePurchase::findOrFail($purchaseId);
        $purchase->update(['points_expire_at' => $data['points_expire_at']]);

        return response()->json(['message' => 'Expiry date updated.']);
    }
}
