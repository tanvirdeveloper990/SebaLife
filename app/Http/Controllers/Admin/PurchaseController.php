<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Package;
use App\Models\PackagePurchase;
use App\Services\HealthPointService;
use App\Services\PurchaseService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Records a package purchase for a customer (the admin side). The employee panel reuses
 * this scoped to that employee's own customers — see Employee\PurchaseController.
 */
class PurchaseController extends Controller
{
    protected function customerQuery(): Builder
    {
        return Customer::query();
    }

    public function index(Request $request): JsonResponse
    {
        $purchases = PackagePurchase::with('customer:id,name,card_number', 'package:id,name,theme', 'employee:id,name,employee_code')
            ->whereIn('customer_id', $this->customerQuery()->pluck('id'))
            ->when($request->search, fn ($q, $s) => $q->whereHas('customer', fn ($w) => $w
                ->where('name', 'like', "%$s%")->orWhere('card_number', 'like', "%$s%")))
            ->latest('purchased_at')->paginate(10);

        // Credit/expire anything due so "available points" on this page is accurate, not stale.
        $service = app(HealthPointService::class);
        $purchases->getCollection()->pluck('customer')->filter()->unique('id')->each(fn ($c) => $service->processDue($c));
        $purchases->getCollection()->each->refresh();

        return response()->json($purchases);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'customer_id' => ['required', 'integer'],
            'package_id' => ['required', 'exists:packages,id'],
            'membership_type' => ['required', 'in:single,joint,family'],
            'duration_months' => ['required', 'integer', 'in:1,3,6,12'],
            'duration_label' => ['nullable', 'string', 'max:50'],
            'amount' => ['required', 'numeric', 'min:0'],
        ]);

        $customer = $this->customerQuery()->findOrFail($data['customer_id']);
        $package = Package::findOrFail($data['package_id']);

        $purchase = app(PurchaseService::class)->purchase(
            $customer, $package, $data['membership_type'], (int) $data['duration_months'], (float) $data['amount'], $data['duration_label'] ?? null
        );

        return response()->json([
            'message' => 'Purchase recorded.',
            'purchase' => $purchase->load('customer:id,name', 'package:id,name'),
        ], 201);
    }
}
