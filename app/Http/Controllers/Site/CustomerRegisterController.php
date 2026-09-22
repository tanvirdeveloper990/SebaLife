<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class CustomerRegisterController extends Controller
{
    public function create()
    {
        return view('site.register', ['districts' => json_decode(file_get_contents(public_path('data/bd-locations.json')))]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'id_choice' => ['required', Rule::in(['age', 'dob'])],
            'age' => ['required_if:id_choice,age', 'nullable', 'integer', 'min:0', 'max:120'],
            'date_of_birth' => ['required_if:id_choice,dob', 'nullable', 'date', 'before:today'],
            'id_type' => ['nullable', Rule::in(['nid', 'passport', 'driving_license'])],
            'id_number' => ['nullable', 'string', 'max:60'],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'email' => ['required', 'email', 'unique:customers'],
            'phone' => ['required', 'string', 'max:30', 'unique:customers'],
            'district' => ['required', 'string', 'max:100'],
            'thana' => ['required', 'string', 'max:100'],
            'customer_address' => ['nullable', 'string', 'max:1000'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'reference' => ['nullable', 'string', 'max:50'],
            'nominees' => ['array', 'max:10'],
            'nominees.*.name' => ['nullable', 'string', 'max:255'],
            'nominees.*.relation' => ['nullable', 'string', 'max:100'],
            'nominees.*.phone' => ['nullable', 'string', 'max:30'],
        ]);

        // The optional reference is an employee code (e.g. EMP0007); the customer is filed under that employee.
        $employeeId = null;
        if (filled($data['reference'] ?? null)) {
            $employeeId = Employee::where('employee_code', trim($data['reference']))->where('is_active', true)->value('id');
            if (! $employeeId) {
                throw ValidationException::withMessages(['reference' => 'This reference ID is not valid.']);
            }
        }

        $customer = Customer::create([
            'first_name' => $data['first_name'], 'last_name' => $data['last_name'] ?? null,
            'email' => $data['email'], 'phone' => $data['phone'], 'password' => $data['password'],
            'age' => $data['id_choice'] === 'age' ? $data['age'] : null,
            'date_of_birth' => $data['id_choice'] === 'dob' ? $data['date_of_birth'] : null,
            'id_type' => $data['id_type'] ?? null, 'id_number' => $data['id_number'] ?? null,
            'gender' => $data['gender'], 'district' => $data['district'], 'thana' => $data['thana'],
            'customer_address' => $data['customer_address'] ?? null,
            'employee_id' => $employeeId,
        ]);

        foreach (array_values($data['nominees'] ?? []) as $i => $row) {
            if (blank($row['name'] ?? null)) {
                continue;
            }
            $customer->nominees()->create(['name' => $row['name'], 'relation' => $row['relation'] ?? null, 'phone' => $row['phone'] ?? null, 'sort_order' => $i]);
        }

        Auth::guard('customer')->login($customer);
        $request->session()->regenerate();

        return redirect('/customer');
    }
}
