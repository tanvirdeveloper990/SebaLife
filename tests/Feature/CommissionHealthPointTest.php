<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\EmployeeCommissionWithdrawal;
use App\Models\HealthPointWithdrawal;
use App\Models\Package;
use App\Models\Setting;
use App\Models\User;
use App\Services\EmployeeCommissionService;
use App\Services\HealthPointService;
use App\Services\PurchaseService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CommissionHealthPointTest extends TestCase
{
    use RefreshDatabase;

    private function scenario(array $settings = []): array
    {
        Setting::create(array_merge(['company_name' => 'Acme'], $settings));
        $employee = Employee::create(['name' => 'Rahim', 'email' => 'rahim@example.com', 'phone' => '01711111111', 'password' => 'secret123']);
        $customer = Customer::create(['name' => 'Karim', 'email' => 'karim@example.com', 'phone' => '01722222222', 'password' => 'secret123', 'employee_id' => $employee->id]);
        $package = Package::create(['name' => 'Silver Package', 'theme' => 'silver', 'status' => true]);

        return [$employee, $customer, $package];
    }

    public function test_one_month_purchase_pays_the_monthly_commission_rate(): void
    {
        [$employee, $customer, $package] = $this->scenario();

        $purchase = app(PurchaseService::class)->purchase($customer, $package, 'single', 1, 1000);

        $this->assertSame('10.00', $purchase->commission_percent);
        $this->assertSame('100.00', $purchase->commission_amount);
        $this->assertSame(100.0, app(EmployeeCommissionService::class)->balance($employee->fresh()));
    }

    public function test_multi_month_purchase_splits_health_points_across_months_and_credits_the_first_immediately(): void
    {
        [$employee, $customer, $package] = $this->scenario();

        // Mirrors the example given: Silver, 6-month Family package at ৳2,260.
        $purchase = app(PurchaseService::class)->purchase($customer, $package, 'family', 6, 2260);

        $this->assertSame('20.00', $purchase->commission_percent);
        $this->assertSame('452.00', $purchase->commission_amount);
        $this->assertSame('565.00', $purchase->health_points_total); // 25% of 2260

        $months = $purchase->creditSchedules()->orderBy('month_index')->pluck('points')->map(fn ($p) => (float) $p);
        $this->assertCount(6, $months);
        $this->assertEqualsWithDelta(565.0, $months->sum(), 0.01); // the 6 slices always add back up to the total

        // The first month's slice is credited the moment the purchase happens.
        $balance = app(HealthPointService::class)->balance($customer->fresh());
        $this->assertEqualsWithDelta((float) $months->first(), $balance, 0.01);
        $this->assertSame(1, $customer->healthPointTransactions()->where('type', 'credit')->count());
    }

    public function test_later_months_are_credited_lazily_as_their_scheduled_date_arrives(): void
    {
        [, $customer, $package] = $this->scenario();
        $purchase = app(PurchaseService::class)->purchase($customer, $package, 'single', 3, 900);

        $service = app(HealthPointService::class);
        $balanceAtPurchase = $service->balance($customer->fresh());

        Carbon::setTestNow(now()->addMonths(2)->addDay());
        $balanceLater = $service->balance($customer->fresh());
        Carbon::setTestNow();

        $this->assertSame(3, $purchase->creditSchedules()->count());
        $this->assertGreaterThan($balanceAtPurchase, $balanceLater);
        $this->assertEqualsWithDelta((float) $purchase->fresh()->health_points_total, $balanceLater, 0.01);
    }

    public function test_unused_points_expire_after_the_grace_period_and_show_up_as_used(): void
    {
        [, $customer, $package] = $this->scenario(['health_point_expiry_days' => 7]);
        $purchase = app(PurchaseService::class)->purchase($customer, $package, 'single', 1, 400);

        $service = app(HealthPointService::class);
        $this->assertGreaterThan(0, $service->balance($customer->fresh()));

        Carbon::setTestNow($purchase->points_expire_at->copy()->addDay());
        $balance = $service->balance($customer->fresh());
        Carbon::setTestNow();

        $this->assertSame(0.0, $balance);
        $this->assertSame(1, $customer->healthPointTransactions()->where('type', 'expire')->count());
    }

    public function test_customer_cannot_request_more_points_than_they_have_and_pending_requests_reserve_the_balance(): void
    {
        [, $customer, $package] = $this->scenario();
        app(PurchaseService::class)->purchase($customer, $package, 'single', 1, 400); // 25% of 400 = 100 points

        $this->postJson('/customer/api/login', ['email' => 'karim@example.com', 'password' => 'secret123'])->assertOk();

        $this->postJson('/customer/api/health-points/withdraw', ['points' => 500, 'wallet_number' => '017', 'bills' => [$this->fakeImage()]])
            ->assertStatus(422)->assertJsonPath('message', 'আপনার বর্তমান হেলথ পয়েন্টের চেয়ে বেশি পয়েন্ট উত্তোলনের অনুরোধ করা যাবে না।');

        $this->postJson('/customer/api/health-points/withdraw', ['points' => 60, 'wallet_number' => '017', 'bills' => [$this->fakeImage()]])
            ->assertCreated();

        // 100 available - 60 reserved by the pending request = 40 left
        $this->getJson('/customer/api/health-points')->assertOk()->assertJsonPath('balance', 40);
    }

    public function test_admin_can_pay_a_different_point_amount_than_requested_with_proof_and_it_appears_in_customer_history(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
        [, $customer, $package] = $this->scenario();
        app(PurchaseService::class)->purchase($customer, $package, 'single', 1, 400); // 100 points

        $withdrawal = $customer->healthPointWithdrawals()->create(['requested_points' => 60, 'wallet_number' => '017', 'status' => 'pending']);

        $admin = User::where('email', 'admin@sebalife.com')->first();
        $this->actingAs($admin)->postJson("/admin/api/health-point-withdrawals/{$withdrawal->id}/pay", [
            'approved_points' => 80, 'proof' => $this->fakeImage(),
        ])->assertOk();

        $withdrawal->refresh();
        $this->assertSame('paid', $withdrawal->status);
        $this->assertSame('80.00', $withdrawal->approved_points);
        $this->assertNotNull($withdrawal->proof_file);
        $this->assertEqualsWithDelta(20.0, app(HealthPointService::class)->balance($customer->fresh()), 0.01);

        $this->postJson('/customer/api/login', ['email' => 'karim@example.com', 'password' => 'secret123'])->assertOk();
        $this->getJson('/customer/api/health-points/withdrawals')->assertOk()
            ->assertJsonPath('withdrawals.0.status', 'paid')->assertJsonPath('withdrawals.0.approved_points', '80.00');
    }

    public function test_admin_cannot_pay_more_health_points_than_the_customer_actually_has(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
        [, $customer, $package] = $this->scenario();
        app(PurchaseService::class)->purchase($customer, $package, 'single', 1, 400); // 100 points

        $withdrawal = $customer->healthPointWithdrawals()->create(['requested_points' => 60, 'wallet_number' => '017', 'status' => 'pending']);

        $admin = User::where('email', 'admin@sebalife.com')->first();
        $this->actingAs($admin)->postJson("/admin/api/health-point-withdrawals/{$withdrawal->id}/pay", [
            'approved_points' => 500, 'proof' => $this->fakeImage(),
        ])->assertStatus(422);

        $this->assertSame('pending', $withdrawal->fresh()->status);
    }

    public function test_employee_withdrawal_request_pay_and_reject_flow(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
        [$employee, $customer, $package] = $this->scenario();
        app(PurchaseService::class)->purchase($customer, $package, 'single', 1, 1000); // 100 commission

        $this->postJson('/employee/api/login', ['email' => 'rahim@example.com', 'password' => 'secret123'])->assertOk();
        $this->postJson('/employee/api/wallet/withdraw', ['amount' => 150])->assertStatus(422); // only 100 available
        $this->postJson('/employee/api/wallet/withdraw', ['amount' => 60])->assertCreated();

        $this->getJson('/employee/api/wallet')->assertOk()->assertJsonPath('balance', 40);

        $withdrawal = EmployeeCommissionWithdrawal::first();
        $admin = User::where('email', 'admin@sebalife.com')->first();
        $this->actingAs($admin)->postJson("/admin/api/commissions/withdrawals/{$withdrawal->id}/pay", ['proof' => $this->fakeImage()])->assertOk();

        $this->assertSame('paid', $withdrawal->fresh()->status);
        $this->assertSame(40.0, app(EmployeeCommissionService::class)->balance($employee->fresh()));
    }

    public function test_settings_control_the_commission_and_health_point_rates(): void
    {
        [, $customer, $package] = $this->scenario(['commission_monthly_percent' => 5, 'commission_other_percent' => 15, 'health_point_percent' => 10, 'health_point_value' => 2]);

        $purchase = app(PurchaseService::class)->purchase($customer, $package, 'single', 3, 1000);

        $this->assertSame('15.00', $purchase->commission_percent);
        $this->assertSame('150.00', $purchase->commission_amount);
        // 10% of 1000 = 100 taka worth of points, at ৳2/point = 50 points
        $this->assertSame('50.00', $purchase->health_points_total);
    }

    public function test_health_point_terms_are_editable_from_settings_and_default_when_blank(): void
    {
        [, $customer,] = $this->scenario();
        $this->postJson('/customer/api/login', ['email' => 'karim@example.com', 'password' => 'secret123'])->assertOk();

        // no custom text yet -> falls back to the built-in default
        $this->getJson('/customer/api/health-points')->assertOk()
            ->assertJsonPath('terms', Setting::DEFAULT_HEALTH_POINT_TERMS);

        Setting::current()->update(['health_point_terms' => 'অ্যাডমিনের লেখা কাস্টম নোটিশ।']);

        $this->getJson('/customer/api/health-points')->assertOk()
            ->assertJsonPath('terms', 'অ্যাডমিনের লেখা কাস্টম নোটিশ।');
    }

    public function test_admin_can_update_health_point_terms_via_settings_endpoint(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@sebalife.com')->first();

        $this->actingAs($admin)->postJson('/admin/api/settings', [
            'company_name' => 'Acme', 'commission_monthly_percent' => 10, 'commission_other_percent' => 20,
            'health_point_percent' => 25, 'health_point_value' => 1, 'health_point_expiry_days' => 7,
            'health_point_terms' => 'নতুন শর্তাবলী এখানে।',
        ])->assertOk()->assertJsonPath('setting.health_point_terms', 'নতুন শর্তাবলী এখানে।');
    }

    public function test_customer_can_see_their_own_purchase_history_with_the_point_schedule(): void
    {
        [, $customer, $package] = $this->scenario();
        app(PurchaseService::class)->purchase($customer, $package, 'family', 6, 2260);

        $this->postJson('/customer/api/login', ['email' => 'karim@example.com', 'password' => 'secret123'])->assertOk();

        $res = $this->getJson('/customer/api/purchases')->assertOk();
        $res->assertJsonPath('purchases.0.duration_label', '6 Months');
        $res->assertJsonCount(6, 'purchases.0.credit_schedules');
        $this->assertTrue($res->json('purchases.0.credit_schedules.0.credited')); // the first month is credited immediately
        $this->assertFalse($res->json('purchases.0.credit_schedules.1.credited'));
    }

    public function test_admin_permissions_protect_wallet_endpoints(): void
    {
        $this->seed(DatabaseSeeder::class);
        $limited = User::create(['name' => 'L', 'email' => 'l@x.com', 'password' => 'secret123']);
        $this->actingAs($limited)->getJson('/admin/api/purchases')->assertForbidden();
        $this->getJson('/admin/api/commissions/employees')->assertForbidden();
        $this->getJson('/admin/api/health-point-withdrawals')->assertForbidden();
    }

    private function fakeImage(): \Illuminate\Http\Testing\File
    {
        return \Illuminate\Http\UploadedFile::fake()->image('bill.jpg');
    }
}
