<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['banners' => Banner::latest()->get()]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'banner_image' => ['required', 'image', 'max:4096'],
            'status' => ['boolean'],
        ]);

        Banner::create([
            'banner_image' => $request->file('banner_image')->store('banners', 'public'),
            'status' => $data['status'] ?? true,
        ]);

        return response()->json(['message' => 'Banner created.'], 201);
    }

    // POST (not PUT) because multipart file uploads don't work with PUT in PHP.
    public function update(Request $request, Banner $banner): JsonResponse
    {
        $data = $request->validate([
            'banner_image' => ['nullable', 'image', 'max:4096'],
            'status' => ['boolean'],
        ]);

        if ($request->hasFile('banner_image')) {
            Storage::disk('public')->delete($banner->banner_image);
            $banner->banner_image = $request->file('banner_image')->store('banners', 'public');
        }
        $banner->status = $data['status'] ?? $banner->status;
        $banner->save();

        return response()->json(['message' => 'Banner updated.']);
    }

    public function destroy(Banner $banner): JsonResponse
    {
        Storage::disk('public')->delete($banner->banner_image);
        $banner->delete();

        return response()->json(['message' => 'Banner deleted.']);
    }
}
