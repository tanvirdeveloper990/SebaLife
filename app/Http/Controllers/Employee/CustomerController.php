<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Admin\CustomerController as BaseController;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/** An employee only ever sees and manages the customers registered under their own ID. */
class CustomerController extends BaseController
{
    protected function query(): Builder
    {
        return Customer::where('employee_id', auth('employee')->id());
    }

    protected function forced(Request $request): array
    {
        return ['employee_id' => auth('employee')->id()];
    }

    protected function rules(?Customer $customer = null): array
    {
        // Reference and package are not the employee's to set.
        return array_diff_key(parent::rules($customer), ['employee_id' => 1, 'package_id' => 1]);
    }
}
