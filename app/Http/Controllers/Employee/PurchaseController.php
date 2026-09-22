<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Admin\PurchaseController as BaseController;
use App\Models\Customer;
use App\Models\Package;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;

/** An employee may only record purchases for the customers registered under their own ID. */
class PurchaseController extends BaseController
{
    protected function customerQuery(): Builder
    {
        return Customer::where('employee_id', auth('employee')->id());
    }

    /** Employees don't manage packages, but need the active list to fill in the purchase form. */
    public function packages(): JsonResponse
    {
        return response()->json(['packages' => Package::where('status', true)->orderBy('sort_order')->orderBy('id')->get()]);
    }
}
