<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Customer CRUD for the admin panel. The employee panel reuses it, scoped to
 * that employee's own customers (see Employee\CustomerController).
 */
class CustomerController extends Controller
{
    protected function query(): Builder
    {
        return Customer::query();
    }

    /** Extra attributes forced onto created customers (employee panel sets the reference here). */
    protected function forced(Request $request): array
    {
        return [];
    }

    protected function rules(?Customer $customer = null): array
    {
        return [
            // Identity: either the plain "name" or first/last name is enough — the model
            // derives "name" from first/last name automatically when they're given.
            'name' => ['required_without:first_name', 'nullable', 'string', 'max:255'],
            'first_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('customers')->ignore($customer?->id)],
            'phone' => ['required', 'string', 'max:30', Rule::unique('customers')->ignore($customer?->id)],
            'password' => [$customer ? 'nullable' : 'required', Password::min(8)],
            'is_active' => ['boolean'],
            'employee_id' => ['nullable', 'exists:employees,id'],
            'package_id' => ['nullable', 'exists:packages,id'],

            // KYC details (optional server-side so a quick add still works; the UI marks the required ones).
            'age' => ['nullable', 'integer', 'min:0', 'max:120'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'id_type' => ['nullable', Rule::in(['nid', 'passport', 'driving_license'])],
            'id_number' => ['nullable', 'string', 'max:60'],
            'gender' => ['nullable', Rule::in(['male', 'female'])],
            'district' => ['nullable', 'string', 'max:100'],
            'thana' => ['nullable', 'string', 'max:100'],
            'customer_address' => ['nullable', 'string', 'max:1000'],

            'nominees' => ['array', 'max:10'],
            'nominees.*.name' => ['nullable', 'string', 'max:255'],
            'nominees.*.relation' => ['nullable', 'string', 'max:100'],
            'nominees.*.phone' => ['nullable', 'string', 'max:30'],
        ];
    }

    public function index(Request $request): JsonResponse
    {
        $customers = $this->query()->with('employee:id,name,employee_code', 'package:id,name', 'nominees')
            ->when($request->search, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%")
                ->orWhere('phone', 'like', "%$s%")->orWhere('card_number', 'like', "%$s%")))
            ->latest()
            ->paginate(10);

        return response()->json($customers);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate($this->rules());
        $customer = Customer::create(collect($data)->except('nominees')->all() + $this->forced($request));
        $this->syncNominees($request, $customer);

        return response()->json(['message' => 'Customer created.'], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $customer = $this->query()->findOrFail($id);
        $data = $request->validate($this->rules($customer));

        if (empty($data['password'])) {
            unset($data['password']);
        }
        // Employees may not reassign customers to someone else.
        $customer->update(array_diff_key(collect($data)->except('nominees')->all(), $this->forced($request)));
        $this->syncNominees($request, $customer);

        return response()->json(['message' => 'Customer updated.']);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->query()->findOrFail($id)->delete();

        return response()->json(['message' => 'Customer deleted.']);
    }

    /** Rebuilds the nominee list from the submitted rows; blank rows are dropped. */
    protected function syncNominees(Request $request, Customer $customer): void
    {
        if (! $request->has('nominees')) {
            return;
        }

        $customer->nominees()->delete();
        $n = 0;
        foreach ($request->input('nominees', []) as $row) {
            if (blank($row['name'] ?? null)) {
                continue;
            }
            $customer->nominees()->create([
                'name' => $row['name'], 'relation' => $row['relation'] ?? null, 'phone' => $row['phone'] ?? null, 'sort_order' => $n++,
            ]);
        }
    }
}
