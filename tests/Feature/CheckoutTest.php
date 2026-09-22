<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Package;
use App\Models\PackageOrder;
use App\Models\PackagePurchase;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function scenario(): array
    {
        Setting::create(['company_name' => 'Acme', 'sslcommerz_store_id' => 'testbox', 'sslcommerz_store_password' => 'qwerty', 'sslcommerz_sandbox' => true]);
        $customer = Customer::create(['name' => 'Karim', 'email' => 'karim@example.com', 'phone' => '01711111111', 'password' => 'secret123']);
        $package = Package::create(['name' => 'Silver Package', 'theme' => 'silver', 'status' => true, 'prices' => [
            ['duration' => '1 Month', 'single' => '275', 'joint' => '360', 'family' => '475'],
            ['duration' => '6 Months', 'single' => '1320', 'joint' => '1880', 'family' => '2260'],
        ]]);

        return [$customer, $package];
    }

    public function test_membership_page_shows_register_link_when_logged_out_and_buy_button_when_a_customer_is_logged_in(): void
    {
        [$customer, ] = $this->scenario();

        $out = $this->get('/membership')->getContent();
        $this->assertStringContainsString(route('register'), $out);
        $this->assertStringNotContainsString('id="pkg-modal-', $out);

        $this->actingAs($customer, 'customer');
        $in = $this->get('/membership')->getContent();
        $this->assertStringContainsString('id="pkg-modal-', $in);
        $this->assertStringContainsString('onclick="openPkgModal(', $in);
    }

    public function test_checkout_requires_a_logged_in_customer(): void
    {
        [, $package] = $this->scenario();

        $this->postJson("/checkout/{$package->id}", ['membership_type' => 'single', 'duration_index' => 0])
            ->assertUnauthorized();
    }

    public function test_checkout_computes_amount_from_the_admin_price_table_and_creates_a_pending_order(): void
    {
        [$customer, $package] = $this->scenario();
        Http::fake(['*/gwprocess/v4/api.php' => Http::response(['status' => 'SUCCESS', 'GatewayPageURL' => 'https://sandbox.sslcommerz.com/pay/abc123'])]);

        $this->actingAs($customer, 'customer')
            ->postJson("/checkout/{$package->id}", ['membership_type' => 'family', 'duration_index' => 1])
            ->assertOk()
            ->assertJsonPath('redirect_url', 'https://sandbox.sslcommerz.com/pay/abc123');

        $order = PackageOrder::first();
        $this->assertSame('2260.00', $order->amount);
        $this->assertSame(6, $order->duration_months);
        $this->assertSame('family', $order->membership_type);
        $this->assertSame('pending', $order->status);
        $this->assertSame($customer->id, $order->customer_id);

        Http::assertSent(function ($request) use ($order) {
            return $request['tran_id'] === $order->tran_id && $request['total_amount'] === '2260.00' && $request['store_id'] === 'testbox';
        });
    }

    public function test_checkout_rejects_a_membership_type_with_no_price_for_that_duration(): void
    {
        [$customer, $package] = $this->scenario();
        $package->update(['prices' => [['duration' => '1 Month', 'single' => '275', 'joint' => '', 'family' => '475']]]);

        $this->actingAs($customer, 'customer')
            ->postJson("/checkout/{$package->id}", ['membership_type' => 'joint', 'duration_index' => 0])
            ->assertStatus(422);

        $this->assertSame(0, PackageOrder::count());
    }

    public function test_successful_payment_creates_the_purchase_with_commission_and_health_points(): void
    {
        [$customer, $package] = $this->scenario();
        $order = PackageOrder::create([
            'tran_id' => 'SLTEST123', 'customer_id' => $customer->id, 'package_id' => $package->id,
            'membership_type' => 'family', 'duration_months' => 6, 'duration_label' => '6 Months', 'amount' => 2260,
        ]);

        Http::fake(['*/validator/api/validationserverAPI.php*' => Http::response([
            'status' => 'VALID', 'tran_id' => 'SLTEST123', 'amount' => '2260.00', 'card_type' => 'bKash',
        ])]);

        $this->post('/checkout/success', ['tran_id' => 'SLTEST123', 'val_id' => 'valid123'])
            ->assertRedirect(route('payment.success', 'SLTEST123'));

        $order->refresh();
        $this->assertSame('paid', $order->status);
        $this->assertNotNull($order->package_purchase_id);

        $this->get(route('payment.success', 'SLTEST123'))->assertOk()
            ->assertSee('পেমেন্ট সফল হয়েছে', false)->assertSee($package->name, false);

        $purchase = PackagePurchase::first();
        $this->assertSame('2260.00', $purchase->amount);
        $this->assertSame('565.00', $purchase->health_points_total); // 25% of 2260, default settings
        $this->assertSame($package->id, $customer->fresh()->package_id);
    }

    public function test_failed_validation_does_not_create_a_purchase(): void
    {
        [$customer, $package] = $this->scenario();
        $order = PackageOrder::create([
            'tran_id' => 'SLBAD1', 'customer_id' => $customer->id, 'package_id' => $package->id,
            'membership_type' => 'single', 'duration_months' => 1, 'duration_label' => '1 Month', 'amount' => 275,
        ]);

        Http::fake(['*/validator/api/validationserverAPI.php*' => Http::response(['status' => 'INVALID_TRANSACTION'])]);

        $this->post('/checkout/success', ['tran_id' => 'SLBAD1', 'val_id' => 'x'])
            ->assertRedirect('/membership?payment=failed');

        $this->assertSame('failed', $order->fresh()->status);
        $this->assertSame(0, PackagePurchase::count());
    }

    /**
     * The real bug this guards against: SSLCommerz calls success/fail/cancel/ipn back via a
     * cross-site POST, which SameSite=Lax silently strips the session cookie from. If those
     * routes still ran StartSession, Laravel would mint a fresh session and its Set-Cookie
     * would overwrite the customer's real one in the browser, logging them out.
     */
    public function test_checkout_callbacks_never_issue_a_session_cookie(): void
    {
        [$customer, $package] = $this->scenario();
        $order = PackageOrder::create([
            'tran_id' => 'NOCOOKIE1', 'customer_id' => $customer->id, 'package_id' => $package->id,
            'membership_type' => 'single', 'duration_months' => 1, 'amount' => 275,
        ]);
        Http::fake(['*/validator/api/validationserverAPI.php*' => Http::response(['status' => 'VALID', 'tran_id' => 'NOCOOKIE1', 'amount' => '275.00'])]);

        $response = $this->post('/checkout/success', ['tran_id' => 'NOCOOKIE1', 'val_id' => 'v1']);
        $cookieNames = collect($response->headers->getCookies())->map->getName()->all();

        $this->assertNotContains(config('session.cookie'), $cookieNames);
    }

    public function test_fail_and_cancel_callbacks_mark_the_order(): void
    {
        [$customer, $package] = $this->scenario();
        $a = PackageOrder::create(['tran_id' => 'A1', 'customer_id' => $customer->id, 'package_id' => $package->id, 'membership_type' => 'single', 'duration_months' => 1, 'amount' => 275]);
        $b = PackageOrder::create(['tran_id' => 'B1', 'customer_id' => $customer->id, 'package_id' => $package->id, 'membership_type' => 'single', 'duration_months' => 1, 'amount' => 275]);

        $this->post('/checkout/fail', ['tran_id' => 'A1'])->assertRedirect('/membership?payment=failed');
        $this->post('/checkout/cancel', ['tran_id' => 'B1'])->assertRedirect('/membership?payment=cancelled');

        $this->assertSame('failed', $a->fresh()->status);
        $this->assertSame('cancelled', $b->fresh()->status);
    }

    public function test_ipn_endpoint_finalizes_the_order_as_a_fallback(): void
    {
        [$customer, $package] = $this->scenario();
        $order = PackageOrder::create([
            'tran_id' => 'IPN1', 'customer_id' => $customer->id, 'package_id' => $package->id,
            'membership_type' => 'single', 'duration_months' => 1, 'amount' => 275,
        ]);
        Http::fake(['*/validator/api/validationserverAPI.php*' => Http::response(['status' => 'VALID', 'tran_id' => 'IPN1', 'amount' => '275.00'])]);

        $this->post('/checkout/ipn', ['tran_id' => 'IPN1', 'val_id' => 'v1'])->assertOk();

        $this->assertSame('paid', $order->fresh()->status);
        $this->assertSame(1, PackagePurchase::count());
    }
}
