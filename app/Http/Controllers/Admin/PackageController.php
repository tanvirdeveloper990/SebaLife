<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['packages' => Package::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function store(Request $request): JsonResponse
    {
        Package::create($this->validated($request) + ['sort_order' => (int) Package::max('sort_order') + 1]);

        return response()->json(['message' => 'Package created.'], 201);
    }

    public function update(Request $request, Package $package): JsonResponse
    {
        $package->update($this->validated($request));

        return response()->json(['message' => 'Package updated.']);
    }

    public function destroy(Package $package): JsonResponse
    {
        $package->delete();

        return response()->json(['message' => 'Package deleted.']);
    }

    public function toggle(Package $package): JsonResponse
    {
        $package->update(['status' => ! $package->status]);

        return response()->json(['message' => 'Status updated.']);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'theme' => ['required', 'in:silver,gold,blue'],
            'status' => ['boolean'],
            'features' => ['array', 'max:20'],
            'features.*' => ['required', 'string', 'max:255'],
            'prices' => ['array', 'max:12'],
            'prices.*.duration' => ['required', 'string', 'max:50'],
            'prices.*.single' => ['nullable', 'string', 'max:50'],
            'prices.*.joint' => ['nullable', 'string', 'max:50'],
            'prices.*.family' => ['nullable', 'string', 'max:50'],
        ]);

        $data['features'] = array_values($data['features'] ?? []);
        $data['prices'] = array_values($data['prices'] ?? []);

        return $data;
    }
}
