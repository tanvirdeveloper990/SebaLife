<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class EmployeeController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        // ?all=1 → light list for dropdowns (e.g. choosing a customer's reference).
        if ($request->boolean('all')) {
            return response()->json(['employees' => Employee::orderBy('name')->get(['id', 'name', 'employee_code'])]);
        }

        $employees = Employee::withCount('customers')
            ->when($request->search, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%")
                ->orWhere('phone', 'like', "%$s%")->orWhere('employee_code', 'like', "%$s%")))
            ->latest()
            ->paginate(10);

        return response()->json($employees);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:employees'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', Password::min(8)],
            'is_active' => ['boolean'],
        ]);

        Employee::create($data);

        return response()->json(['message' => 'Employee created.'], 201);
    }

    public function update(Request $request, Employee $employee): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('employees')->ignore($employee->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', Password::min(8)],
            'is_active' => ['boolean'],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }
        $employee->update($data);

        return response()->json(['message' => 'Employee updated.']);
    }

    public function destroy(Employee $employee): JsonResponse
    {
        // Customers stay, they just lose their reference (FK is nullOnDelete).
        $employee->delete();

        return response()->json(['message' => 'Employee deleted.']);
    }
}
