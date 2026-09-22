<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $faqs = Faq::when($request->search, fn ($q, $s) => $q->where('question', 'like', "%$s%"))
            ->latest()
            ->paginate(10);

        return response()->json($faqs);
    }

    public function store(Request $request): JsonResponse
    {
        Faq::create($this->validated($request));

        return response()->json(['message' => 'FAQ created.'], 201);
    }

    public function update(Request $request, Faq $faq): JsonResponse
    {
        $faq->update($this->validated($request));

        return response()->json(['message' => 'FAQ updated.']);
    }

    public function destroy(Faq $faq): JsonResponse
    {
        $faq->delete();

        return response()->json(['message' => 'FAQ deleted.']);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:5000'],
            'status' => ['boolean'],
        ]);
    }
}
