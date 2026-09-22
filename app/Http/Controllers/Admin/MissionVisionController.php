<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MissionVision;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MissionVisionController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['items' => MissionVision::with('items')->latest()->get()]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($request, $data) {
            $mv = MissionVision::create($this->mainData($request, $data));
            $this->syncItems($request, $mv);
        });

        return response()->json(['message' => 'Created successfully.'], 201);
    }

    // POST (not PUT) because multipart file uploads don't work with PUT in PHP.
    public function update(Request $request, MissionVision $mission): JsonResponse
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($request, $data, $mission) {
            $attrs = $this->mainData($request, $data);
            if (isset($attrs['image']) && $mission->image) {
                Storage::disk('public')->delete($mission->image);
            }
            $mission->update($attrs);
            $this->syncItems($request, $mission);
        });

        return response()->json(['message' => 'Updated successfully.']);
    }

    public function destroy(MissionVision $mission): JsonResponse
    {
        foreach ($mission->items as $item) {
            if ($item->icon) {
                Storage::disk('public')->delete($item->icon);
            }
        }
        if ($mission->image) {
            Storage::disk('public')->delete($mission->image);
        }
        $mission->delete();

        return response()->json(['message' => 'Deleted successfully.']);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:3000'],
            'focus_title' => ['nullable', 'string', 'max:255'],
            'status' => ['boolean'],
            'image' => ['nullable', 'image', 'max:4096'],
            'items' => ['array', 'max:12'],
            'items.*.id' => ['nullable', 'integer'],
            'items.*.title' => ['required', 'string', 'max:255'],
            'items.*.text' => ['nullable', 'string', 'max:1000'],
            'items.*.color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'items.*.icon' => ['nullable', 'image', 'max:2048'],
        ]);
    }

    private function mainData(Request $request, array $data): array
    {
        $attrs = collect($data)->only(['title', 'description', 'focus_title', 'status'])->all();
        if ($request->hasFile('image')) {
            $attrs['image'] = $request->file('image')->store('missions', 'public');
        }

        return $attrs;
    }

    /** Create/update submitted items, drop the ones no longer submitted. */
    private function syncItems(Request $request, MissionVision $mv): void
    {
        $existing = $mv->items()->get()->keyBy('id');
        $keep = [];

        foreach ($request->input('items', []) as $i => $row) {
            $attrs = [
                'title' => $row['title'],
                'text' => $row['text'] ?? null,
                'color' => $row['color'],
                'sort_order' => $i,
            ];
            $item = isset($row['id']) ? $existing->get((int) $row['id']) : null;

            if ($file = $request->file("items.$i.icon")) {
                if ($item?->icon) {
                    Storage::disk('public')->delete($item->icon);
                }
                $attrs['icon'] = $file->store('missions/icons', 'public');
            }

            if ($item) {
                $item->update($attrs);
            } else {
                $item = $mv->items()->create($attrs);
            }
            $keep[] = $item->id;
        }

        foreach ($existing->except($keep) as $gone) {
            if ($gone->icon) {
                Storage::disk('public')->delete($gone->icon);
            }
            $gone->delete();
        }
    }
}
