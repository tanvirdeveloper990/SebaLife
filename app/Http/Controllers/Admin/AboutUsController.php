<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AboutUsController extends Controller
{
    public function show(): JsonResponse
    {
        return response()->json(['about' => AboutUs::current()]);
    }

    public function update(Request $request): JsonResponse
    {
        $rules = [
            'title1' => ['nullable', 'string', 'max:255'],
            'title2' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'badge_title' => ['nullable', 'string', 'max:255'],
            'badge_subtitle' => ['nullable', 'string', 'max:255'],
        ];
        foreach (range(1, 4) as $i) {
            $rules["card{$i}_count"] = ['nullable', 'string', 'max:100'];
            $rules["card{$i}_text"] = ['nullable', 'string', 'max:255'];
        }
        foreach (AboutUs::IMAGES as $f) {
            $rules[$f] = ['nullable', 'image', 'max:4096'];
        }

        $request->validate($rules);

        $about = AboutUs::current();
        $data = $request->only(AboutUs::TEXTS);

        foreach (AboutUs::IMAGES as $f) {
            if ($request->hasFile($f)) {
                $about->deleteImage($f);
                $data[$f] = $request->file($f)->store('about', 'public');
            }
        }

        $about->update($data);

        return response()->json(['about' => $about->fresh(), 'message' => 'About Us updated.']);
    }
}
