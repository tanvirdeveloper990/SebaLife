<?php

namespace App\Services;

use App\Models\PackageOrder;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;

/**
 * Thin wrapper around SSLCommerz's Session (init) and Validation APIs.
 * Docs: https://developer.sslcommerz.com/doc/v4/
 */
class SslcommerzService
{
    private function baseUrl(bool $sandbox): string
    {
        return $sandbox ? 'https://sandbox.sslcommerz.com' : 'https://securepay.sslcommerz.com';
    }

    public function configured(): bool
    {
        $s = Setting::current();

        return filled($s->sslcommerz_store_id) && filled($s->sslcommerz_store_password);
    }

    /** Starts a payment session for an order; returns the GatewayPageURL to redirect the customer to. */
    public function initiate(PackageOrder $order): string
    {
        $s = Setting::current();
        if (! $this->configured()) {
            throw new \RuntimeException('Online payment is not configured yet. Please contact support.');
        }

        $customer = $order->customer;

        $response = Http::asForm()->post($this->baseUrl((bool) $s->sslcommerz_sandbox).'/gwprocess/v4/api.php', [
            'store_id' => $s->sslcommerz_store_id,
            'store_passwd' => $s->sslcommerz_store_password,
            'total_amount' => (string) $order->amount,
            'currency' => 'BDT',
            'tran_id' => $order->tran_id,
            'success_url' => route('checkout.success'),
            'fail_url' => route('checkout.fail'),
            'cancel_url' => route('checkout.cancel'),
            'ipn_url' => route('checkout.ipn'),
            'product_name' => $order->package->name.' — '.$order->duration_label,
            'product_category' => 'Membership',
            'product_profile' => 'general',
            'cus_name' => $customer->name,
            'cus_email' => $customer->email,
            'cus_add1' => $customer->customer_address ?: 'N/A',
            'cus_city' => $customer->district ?: 'Dhaka',
            'cus_country' => 'Bangladesh',
            'cus_phone' => $customer->phone,
            'shipping_method' => 'NO',
            'num_of_item' => 1,
            'value_a' => (string) $order->id, // carried through to the callback so we can find the order again
        ])->json();

        if (($response['status'] ?? null) !== 'SUCCESS' || empty($response['GatewayPageURL'])) {
            throw new \RuntimeException($response['failedreason'] ?? 'Could not start the payment session.');
        }

        return $response['GatewayPageURL'];
    }

    /** Confirms with SSLCommerz that a transaction genuinely succeeded — never trust the callback alone. */
    public function validateTransaction(string $valId): array
    {
        $s = Setting::current();

        return Http::get($this->baseUrl((bool) $s->sslcommerz_sandbox).'/validator/api/validationserverAPI.php', [
            'val_id' => $valId,
            'store_id' => $s->sslcommerz_store_id,
            'store_passwd' => $s->sslcommerz_store_password,
            'format' => 'json',
        ])->json() ?? [];
    }
}
