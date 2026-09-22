<?php

use App\Http\Controllers\Admin\AboutUsController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CommissionController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\HealthPointController as AdminHealthPointController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\MissionVisionController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\PurchaseController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Customer\HealthPointController as CustomerHealthPointController;
use App\Http\Controllers\Customer\PurchaseController as CustomerPurchaseController;
use App\Http\Controllers\Employee\CustomerController as EmployeeCustomerController;
use App\Http\Controllers\Employee\DashboardController as EmployeeDashboardController;
use App\Http\Controllers\Employee\PurchaseController as EmployeePurchaseController;
use App\Http\Controllers\Employee\WalletController as EmployeeWalletController;
use App\Http\Controllers\Portal\CustomerAuthController;
use App\Http\Controllers\Portal\EmployeeAuthController;
use App\Http\Controllers\Site\CheckoutController;
use App\Http\Controllers\Site\ContactController;
use App\Http\Controllers\Site\CustomerRegisterController;
use App\Http\Controllers\Site\EmployeeRegisterController;
use App\Http\Controllers\Site\PageController;
use Illuminate\Support\Facades\Route;

// Public website
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('about-us', [PageController::class, 'about'])->name('about');
Route::get('mission-vision', [PageController::class, 'mission'])->name('mission');
Route::get('membership', [PageController::class, 'membership'])->name('membership');
Route::get('contact', [PageController::class, 'contact'])->name('contact');
Route::post('contact', [ContactController::class, 'store'])->name('contact.store')->middleware('throttle:10,1');
Route::get('faq', [PageController::class, 'faq'])->name('faq');
Route::get('services', [PageController::class, 'services'])->name('services');
Route::get('services/{slug}', [PageController::class, 'service'])->name('service');

Route::prefix('admin/api')->group(function () {
    Route::get('branding', [SettingController::class, 'branding']);
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1');

    Route::middleware('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
        Route::post('profile', [ProfileController::class, 'update']);
        Route::post('profile/password', [ProfileController::class, 'password']);

        Route::get('dashboard', [DashboardController::class, 'index'])->middleware('permission:dashboard.view');

        Route::get('settings', [SettingController::class, 'show'])->middleware('permission:settings.view');
        Route::post('settings', [SettingController::class, 'update'])->middleware('permission:settings.update');
        Route::post('membership-content', [SettingController::class, 'updateMembershipContent'])->middleware('permission:settings.update');

        Route::get('banners', [BannerController::class, 'index'])->middleware('permission:banners.view');
        Route::post('banners', [BannerController::class, 'store'])->middleware('permission:banners.create');
        Route::post('banners/{banner}', [BannerController::class, 'update'])->middleware('permission:banners.edit');
        Route::delete('banners/{banner}', [BannerController::class, 'destroy'])->middleware('permission:banners.delete');

        Route::get('faqs', [FaqController::class, 'index'])->middleware('permission:faqs.view');
        Route::post('faqs', [FaqController::class, 'store'])->middleware('permission:faqs.create');
        Route::put('faqs/{faq}', [FaqController::class, 'update'])->middleware('permission:faqs.edit');
        Route::delete('faqs/{faq}', [FaqController::class, 'destroy'])->middleware('permission:faqs.delete');

        Route::get('reviews', [ReviewController::class, 'index'])->middleware('permission:reviews.view');
        Route::post('reviews', [ReviewController::class, 'store'])->middleware('permission:reviews.create');
        Route::post('reviews/{review}', [ReviewController::class, 'update'])->middleware('permission:reviews.edit');
        Route::delete('reviews/{review}', [ReviewController::class, 'destroy'])->middleware('permission:reviews.delete');

        Route::get('missions', [MissionVisionController::class, 'index'])->middleware('permission:missions.view');
        Route::post('missions', [MissionVisionController::class, 'store'])->middleware('permission:missions.create');
        Route::post('missions/{mission}', [MissionVisionController::class, 'update'])->middleware('permission:missions.edit');
        Route::delete('missions/{mission}', [MissionVisionController::class, 'destroy'])->middleware('permission:missions.delete');

        Route::get('services', [ServiceController::class, 'index'])->middleware('permission:services.view');
        Route::get('services/{service}', [ServiceController::class, 'show'])->middleware('permission:services.view|services.edit');
        Route::post('services', [ServiceController::class, 'store'])->middleware('permission:services.create');
        Route::post('services/{service}/toggle', [ServiceController::class, 'toggle'])->middleware('permission:services.edit');
        Route::post('services/{service}', [ServiceController::class, 'update'])->middleware('permission:services.edit');
        Route::delete('services/{service}', [ServiceController::class, 'destroy'])->middleware('permission:services.delete');

        Route::get('packages', [PackageController::class, 'index'])->middleware('permission:packages.view');
        Route::post('packages', [PackageController::class, 'store'])->middleware('permission:packages.create');
        Route::post('packages/{package}/toggle', [PackageController::class, 'toggle'])->middleware('permission:packages.edit');
        Route::put('packages/{package}', [PackageController::class, 'update'])->middleware('permission:packages.edit');
        Route::delete('packages/{package}', [PackageController::class, 'destroy'])->middleware('permission:packages.delete');

        Route::get('payment-methods', [PaymentMethodController::class, 'index'])->middleware('permission:payment-methods.view');
        Route::post('payment-methods', [PaymentMethodController::class, 'store'])->middleware('permission:payment-methods.create');
        Route::post('payment-methods/{paymentMethod}', [PaymentMethodController::class, 'update'])->middleware('permission:payment-methods.edit');
        Route::delete('payment-methods/{paymentMethod}', [PaymentMethodController::class, 'destroy'])->middleware('permission:payment-methods.delete');

        Route::get('employees', [EmployeeController::class, 'index'])->middleware('permission:employees.view|customers.create|customers.edit');
        Route::post('employees', [EmployeeController::class, 'store'])->middleware('permission:employees.create');
        Route::put('employees/{employee}', [EmployeeController::class, 'update'])->middleware('permission:employees.edit');
        Route::delete('employees/{employee}', [EmployeeController::class, 'destroy'])->middleware('permission:employees.delete');

        Route::get('customers', [CustomerController::class, 'index'])->middleware('permission:customers.view');
        Route::post('customers', [CustomerController::class, 'store'])->middleware('permission:customers.create');
        Route::put('customers/{id}', [CustomerController::class, 'update'])->middleware('permission:customers.edit');
        Route::delete('customers/{id}', [CustomerController::class, 'destroy'])->middleware('permission:customers.delete');

        Route::get('purchases', [PurchaseController::class, 'index'])->middleware('permission:purchases.view');
        Route::post('purchases', [PurchaseController::class, 'store'])->middleware('permission:purchases.create');

        Route::get('commissions/employees', [CommissionController::class, 'employees'])->middleware('permission:commissions.view');
        Route::get('commissions/withdrawals', [CommissionController::class, 'withdrawals'])->middleware('permission:commissions.view');
        Route::post('commissions/withdrawals/{withdrawal}/pay', [CommissionController::class, 'pay'])->middleware('permission:commissions.manage');
        Route::post('commissions/withdrawals/{withdrawal}/reject', [CommissionController::class, 'reject'])->middleware('permission:commissions.manage');

        Route::get('health-point-withdrawals', [AdminHealthPointController::class, 'index'])->middleware('permission:health-points.view');
        Route::post('health-point-withdrawals/{withdrawal}/pay', [AdminHealthPointController::class, 'pay'])->middleware('permission:health-points.manage');
        Route::post('health-point-withdrawals/{withdrawal}/reject', [AdminHealthPointController::class, 'reject'])->middleware('permission:health-points.manage');
        Route::post('purchases/{purchaseId}/extend-expiry', [AdminHealthPointController::class, 'extendExpiry'])->middleware('permission:health-points.manage');

        Route::get('messages', [ContactMessageController::class, 'index'])->middleware('permission:messages.view');
        Route::post('messages/{message}/read', [ContactMessageController::class, 'read'])->middleware('permission:messages.view');
        Route::delete('messages/{message}', [ContactMessageController::class, 'destroy'])->middleware('permission:messages.delete');

        Route::get('about', [AboutUsController::class, 'show'])->middleware('permission:about.view');
        Route::post('about', [AboutUsController::class, 'update'])->middleware('permission:about.update');

        Route::get('roles', [RoleController::class, 'index'])->middleware('permission:roles.view|users.create|users.edit');
        Route::post('roles', [RoleController::class, 'store'])->middleware('permission:roles.create');
        Route::put('roles/{role}', [RoleController::class, 'update'])->middleware('permission:roles.edit');
        Route::delete('roles/{role}', [RoleController::class, 'destroy'])->middleware('permission:roles.delete');

        Route::get('users', [UserController::class, 'index'])->middleware('permission:users.view');
        Route::post('users', [UserController::class, 'store'])->middleware('permission:users.create');
        Route::put('users/{user}', [UserController::class, 'update'])->middleware('permission:users.edit');
        Route::delete('users/{user}', [UserController::class, 'destroy'])->middleware('permission:users.delete');
    });
});

// Employee portal API
Route::prefix('employee/api')->group(function () {
    Route::post('login', [EmployeeAuthController::class, 'login'])->middleware('throttle:10,1');

    Route::middleware('auth:employee')->group(function () {
        Route::post('logout', [EmployeeAuthController::class, 'logout']);
        Route::get('me', [EmployeeAuthController::class, 'me']);
        Route::post('profile', [EmployeeAuthController::class, 'profile']);
        Route::post('profile/password', [EmployeeAuthController::class, 'password']);

        Route::get('dashboard', [EmployeeDashboardController::class, 'index']);
        Route::get('customers', [EmployeeCustomerController::class, 'index']);
        Route::post('customers', [EmployeeCustomerController::class, 'store']);
        Route::put('customers/{id}', [EmployeeCustomerController::class, 'update']);
        Route::delete('customers/{id}', [EmployeeCustomerController::class, 'destroy']);

        Route::get('purchases', [EmployeePurchaseController::class, 'index']);
        Route::post('purchases', [EmployeePurchaseController::class, 'store']);
        Route::get('packages', [EmployeePurchaseController::class, 'packages']);

        Route::get('wallet', [EmployeeWalletController::class, 'show']);
        Route::post('wallet/withdraw', [EmployeeWalletController::class, 'requestWithdrawal']);
    });
});

// Customer portal API
Route::prefix('customer/api')->group(function () {
    Route::post('login', [CustomerAuthController::class, 'login'])->middleware('throttle:10,1');

    Route::middleware('auth:customer')->group(function () {
        Route::post('logout', [CustomerAuthController::class, 'logout']);
        Route::get('me', [CustomerAuthController::class, 'me']);
        Route::post('profile', [CustomerAuthController::class, 'profile']);
        Route::post('profile/password', [CustomerAuthController::class, 'password']);

        Route::get('health-points', [CustomerHealthPointController::class, 'show']);
        Route::get('health-points/withdrawals', [CustomerHealthPointController::class, 'withdrawals']);
        Route::post('health-points/withdraw', [CustomerHealthPointController::class, 'requestWithdrawal']);

        Route::get('purchases', [CustomerPurchaseController::class, 'index']);
    });
});

// Customer self-registration (website)
Route::get('register', [CustomerRegisterController::class, 'create'])->name('register');
Route::post('register', [CustomerRegisterController::class, 'store'])->middleware('throttle:10,1');

Route::get('employee/register', [EmployeeRegisterController::class, 'create'])->name('employee.register');
Route::post('employee/register', [EmployeeRegisterController::class, 'store'])->middleware('throttle:10,1');

// SSLCommerz checkout — store() is the logged-in customer starting a payment; the rest are
// called back by SSLCommerz itself (a cross-site POST from their page), so they carry no
// session/CSRF (see bootstrap/app.php) and must never touch/replace the session cookie —
// SameSite=Lax already drops it on the way in, and if we let StartSession issue a fresh one
// here it overwrites the customer's real session cookie and silently logs them out.
// The named routes must also come before the "checkout/{package}" wildcard or it swallows them.
Route::match(['get', 'post'], 'checkout/success', [CheckoutController::class, 'success'])
    ->withoutMiddleware([\Illuminate\Session\Middleware\StartSession::class, \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class, \Illuminate\View\Middleware\ShareErrorsFromSession::class, \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
    ->name('checkout.success');
Route::match(['get', 'post'], 'checkout/fail', [CheckoutController::class, 'fail'])
    ->withoutMiddleware([\Illuminate\Session\Middleware\StartSession::class, \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class, \Illuminate\View\Middleware\ShareErrorsFromSession::class, \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
    ->name('checkout.fail');
Route::match(['get', 'post'], 'checkout/cancel', [CheckoutController::class, 'cancel'])
    ->withoutMiddleware([\Illuminate\Session\Middleware\StartSession::class, \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class, \Illuminate\View\Middleware\ShareErrorsFromSession::class, \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
    ->name('checkout.cancel');
Route::post('checkout/ipn', [CheckoutController::class, 'ipn'])
    ->withoutMiddleware([\Illuminate\Session\Middleware\StartSession::class, \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class, \Illuminate\View\Middleware\ShareErrorsFromSession::class, \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
    ->name('checkout.ipn');

// Normal route (full session/auth) — where success() redirects the browser to afterwards.
Route::get('payment/success/{tranId}', [CheckoutController::class, 'successPage'])->name('payment.success');
Route::post('checkout/{package}', [CheckoutController::class, 'store'])->middleware(['auth:customer', 'throttle:20,1']);

// Vue SPA shells
Route::view('/admin/{any?}', 'admin')->where('any', '^(?!api).*$');
Route::view('/employee/{any?}', 'admin')->where('any', '^(?!api).*$');
Route::view('/customer/{any?}', 'admin')->where('any', '^(?!api).*$');