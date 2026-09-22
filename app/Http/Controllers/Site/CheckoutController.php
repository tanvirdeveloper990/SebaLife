<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageOrder;
use App\Services\PurchaseService;
use App\Services\SslcommerzService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Package checkout via SSLCommerz. store() is hit by a logged-in customer (AJAX from the
 * membership page); success/fail/cancel/ipn are called back by SSLCommerz itself, so they
 * carry no Laravel session/CSRF — the transaction is always re-verified server-to-server
 * with validateTransaction() before anything is credited.
 */
class CheckoutController extends Controller
{
    public function store(Request $request, Package $package, SslcommerzService $sslcommerz): JsonResponse
    {
        $customer = Auth::guard('customer')->user();

        $data = $request->validate([
            'membership_type' => ['required', 'in:single,joint,family'],
            'duration_index' => ['required', 'integer', 'min:0'],
        ]);

        $row = ($package->prices ?? [])[$data['duration_index']] ?? null;
        if (! $row) {
            return response()->json(['message' => 'That plan is no longer available.'], 422);
        }

        $amount = (float) preg_replace('/[^\d.]/', '', (string) ($row[$data['membership_type']] ?? ''));
        if ($amount <= 0) {
            return response()->json(['message' => 'This membership type has no price set for that duration.'], 422);
        }
        preg_match('/\d+/', (string) $row['duration'], $m);
        $months = (int) ($m[0] ?? 1);

        $order = PackageOrder::create([
            'tran_id' => 'SL'.now()->format('ymdHis').Str::upper(Str::random(6)),
            'customer_id' => $customer->id, 'package_id' => $package->id,
            'membership_type' => $data['membership_type'], 'duration_months' => $months,
            'duration_label' => $row['duration'] ?? "{$months} Month(s)", 'amount' => $amount,
        ]);

        try {
            $url = $sslcommerz->initiate($order);
        } catch (\RuntimeException $e) {
            $order->update(['status' => 'failed']);

            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['redirect_url' => $url]);
    }

    /**
     * SSLCommerz redirects the customer's browser here via a cross-site POST, so — per the
     * route definition — this request never touches the session (see routes/web.php). We
     * redirect to a normal route for the actual success page; that next request is an
     * ordinary same-site GET, so the customer's real session cookie survives untouched.
     */
    public function success(Request $request, SslcommerzService $sslcommerz, PurchaseService $purchaseService): RedirectResponse
    {
        $order = PackageOrder::where('tran_id', $request->input('tran_id'))->first();
        if (! $order) {
            return redirect('/membership');
        }
        if ($order->status === 'paid') {
            return redirect()->route('payment.success', $order->tran_id);
        }

        $result = $this->confirm($order, $request, $sslcommerz, $purchaseService);

        return $result
            ? redirect()->route('payment.success', $order->tran_id)
            : redirect('/membership?payment=failed');
    }

    /** The actual "thank you" page — a normal route, so it renders with full session/auth. */
    public function successPage(string $tranId): View
    {
        $order = PackageOrder::where('tran_id', $tranId)->where('status', 'paid')->with('package')->first();

        return view('site.checkout-success', ['order' => $order]);
    }

    public function fail(Request $request): RedirectResponse
    {
        PackageOrder::where('tran_id', $request->input('tran_id'))->where('status', 'pending')->update(['status' => 'failed']);

        return redirect('/membership?payment=failed');
    }

    public function cancel(Request $request): RedirectResponse
    {
        PackageOrder::where('tran_id', $request->input('tran_id'))->where('status', 'pending')->update(['status' => 'cancelled']);

        return redirect('/membership?payment=cancelled');
    }

    /** Server-to-server notification — a safety net in case the browser never reaches success(). */
    public function ipn(Request $request, SslcommerzService $sslcommerz, PurchaseService $purchaseService): string
    {
        $order = PackageOrder::where('tran_id', $request->input('tran_id'))->first();
        if ($order && $order->status !== 'paid') {
            $this->confirm($order, $request, $sslcommerz, $purchaseService);
        }

        return 'OK';
    }

    private function confirm(PackageOrder $order, Request $request, SslcommerzService $sslcommerz, PurchaseService $purchaseService): bool
    {
        $valId = $request->input('val_id');
        if (! $valId) {
            return false;
        }

        $result = $sslcommerz->validateTransaction($valId);
        $validStatus = in_array($result['status'] ?? null, ['VALID', 'VALIDATED'], true);
        $amountMatches = abs(((float) ($result['amount'] ?? 0)) - (float) $order->amount) < 0.5;

        if (! $validStatus || ! $amountMatches || ($result['tran_id'] ?? null) !== $order->tran_id) {
            $order->update(['status' => 'failed']);

            return false;
        }

        $purchase = $purchaseService->purchase(
            $order->customer, $order->package, $order->membership_type, $order->duration_months, (float) $order->amount, $order->duration_label
        );

        $order->update([
            'status' => 'paid', 'val_id' => $valId, 'payment_method' => $result['card_type'] ?? null,
            'package_purchase_id' => $purchase->id, 'paid_at' => now(),
        ]);

        return true;
    }
}
