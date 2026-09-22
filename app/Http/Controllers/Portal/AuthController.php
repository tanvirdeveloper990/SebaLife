<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rules\Password;

/**
 * Login / logout / profile for the two portals. The guard ('employee' or
 * 'customer') is set by the small subclasses (EmployeeAuthController / CustomerAuthController).
 */
abstract class AuthController extends Controller
{
    protected string $guard;

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::guard($this->guard)->attempt([...$data, 'is_active' => true], $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => 'Invalid credentials or inactive account.']);
        }

        $request->session()->regenerate();

        return response()->json(['user' => Auth::guard($this->guard)->user()->payload()]);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::guard($this->guard)->logout();

        return response()->json(['ok' => true]);
    }

    public function me(): JsonResponse
    {
        return response()->json(['user' => Auth::guard($this->guard)->user()->payload()]);
    }

    public function profile(Request $request): JsonResponse
    {
        $user = Auth::guard($this->guard)->user();
        $table = $this->guard === 'employee' ? 'employees' : 'customers';

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique($table)->ignore($user->id)],
            'phone' => [$this->guard === 'customer' ? 'required' : 'nullable', 'string', 'max:30', Rule::unique($table)->ignore($user->id)],
        ]);
        $user->update($data);

        return response()->json(['user' => $user->fresh()->payload()]);
    }

    public function password(Request $request): JsonResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password:'.$this->guard],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        Auth::guard($this->guard)->user()->update(['password' => $request->password]);

        return response()->json(['message' => 'Password updated successfully.']);
    }
}
