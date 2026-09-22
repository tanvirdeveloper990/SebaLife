<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    private const TEXTS = [
        'title', 'hero_title', 'hero_text', 'button_text', 'overview_title',
        'overview_description', 'features_title', 'why_title', 'status',
    ];

    public function index(Request $request): JsonResponse
    {
        $services = Service::withCount('features')
            ->when($request->search, fn ($q, $s) => $q->where('title', 'like', "%$s%"))
            ->latest()
            ->paginate(10);

        return response()->json($services);
    }

    public function show(Service $service): JsonResponse
    {
        return response()->json(['service' => $service->load('features', 'points')]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate($this->rules());

        $service = DB::transaction(function () use ($request) {
            $attrs = $request->only(self::TEXTS) + ['slug' => $this->uniqueSlug($request->title)];
            $attrs['status'] = $request->boolean('status');
            foreach (Service::IMAGES as $f) {
                if ($request->hasFile($f)) {
                    $attrs[$f] = $request->file($f)->store('services', 'public');
                }
            }
            $service = Service::create($attrs);
            $this->syncChildren($request, $service);

            return $service;
        });

        return response()->json(['message' => 'Service created.', 'id' => $service->id], 201);
    }

    // POST (not PUT) because multipart file uploads don't work with PUT in PHP.
    public function update(Request $request, Service $service): JsonResponse
    {
        $request->validate($this->rules());

        DB::transaction(function () use ($request, $service) {
            $attrs = $request->only(self::TEXTS);
            $attrs['status'] = $request->boolean('status');
            foreach (Service::IMAGES as $f) {
                if ($request->hasFile($f)) {
                    $this->deleteFile($service->$f);
                    $attrs[$f] = $request->file($f)->store('services', 'public');
                }
            }
            $service->update($attrs);
            $this->syncChildren($request, $service);
        });

        return response()->json(['message' => 'Service updated.']);
    }

    public function destroy(Service $service): JsonResponse
    {
        foreach (Service::IMAGES as $f) {
            $this->deleteFile($service->$f);
        }
        foreach ($service->features as $feature) {
            $this->deleteFile($feature->icon);
        }
        $service->delete();

        return response()->json(['message' => 'Service deleted.']);
    }

    /** Quick status toggle from the list page. */
    public function toggle(Service $service): JsonResponse
    {
        $service->update(['status' => ! $service->status]);

        return response()->json(['message' => 'Status updated.']);
    }

    private function rules(): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'hero_title' => ['nullable', 'string', 'max:255'],
            'hero_text' => ['nullable', 'string', 'max:1000'],
            'button_text' => ['nullable', 'string', 'max:100'],
            'overview_title' => ['nullable', 'string', 'max:255'],
            'overview_description' => ['nullable', 'string', 'max:5000'],
            'features_title' => ['nullable', 'string', 'max:255'],
            'why_title' => ['nullable', 'string', 'max:255'],
            'status' => ['boolean'],
            'features' => ['array', 'max:12'],
            'features.*.id' => ['nullable', 'integer'],
            'features.*.title' => ['required', 'string', 'max:255'],
            'features.*.text' => ['nullable', 'string', 'max:1000'],
            'features.*.color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'features.*.icon' => ['nullable', 'image', 'max:2048'],
            'points' => ['array', 'max:20'],
            'points.*' => ['required', 'string', 'max:255'],
        ];
        foreach (Service::IMAGES as $f) {
            $rules[$f] = ['nullable', 'image', 'max:4096'];
        }

        return $rules;
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'service';
        $slug = $base;
        for ($i = 2; Service::where('slug', $slug)->exists(); $i++) {
            $slug = "$base-$i";
        }

        return $slug;
    }

    private function deleteFile(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }

    private function syncChildren(Request $request, Service $service): void
    {
        // Key features (with optional icon upload); rows not submitted are removed.
        $existing = $service->features()->get()->keyBy('id');
        $keep = [];

        foreach ($request->input('features', []) as $i => $row) {
            $attrs = ['title' => $row['title'], 'text' => $row['text'] ?? null, 'color' => $row['color'], 'sort_order' => $i];
            $feature = isset($row['id']) ? $existing->get((int) $row['id']) : null;

            if ($file = $request->file("features.$i.icon")) {
                $this->deleteFile($feature?->icon);
                $attrs['icon'] = $file->store('services/icons', 'public');
            }

            $feature ? $feature->update($attrs) : $feature = $service->features()->create($attrs);
            $keep[] = $feature->id;
        }

        foreach ($existing->except($keep) as $gone) {
            $this->deleteFile($gone->icon);
            $gone->delete();
        }

        // "Why choose" bullet points are plain text, so just rebuild them.
        $service->points()->delete();
        foreach (array_values($request->input('points', [])) as $i => $text) {
            $service->points()->create(['text' => $text, 'sort_order' => $i]);
        }
    }
}
