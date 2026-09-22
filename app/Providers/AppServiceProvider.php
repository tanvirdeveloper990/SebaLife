<?php

namespace App\Providers;

use App\Models\Service;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Company settings and the Services menu are needed on every public page.
        View::composer('site.*', function ($view) {
            // The public site shares its session with the customer/employee portals, so a
            // logged-in member or staffer is recognised here too (header shows their name
            // instead of Login/Become a Member).
            $portalUser = Auth::guard('customer')->user() ?? Auth::guard('employee')->user();
            $portalArea = $portalUser instanceof \App\Models\Employee ? 'employee' : ($portalUser ? 'customer' : null);

            $view->with('site', Setting::current())
                ->with('navServices', Service::where('status', true)->orderBy('id')->get(['id', 'title', 'slug']))
                ->with('portalUser', $portalUser)
                ->with('portalArea', $portalArea)
                ->with('portalLink', $portalArea ? "/$portalArea" : null);
        });

        Gate::before(fn ($user) => $user->hasRole('Super Admin') ? true : null);
    }
}
