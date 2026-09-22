<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Messages sent from the website's contact form. */
class ContactMessageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $messages = ContactMessage::query()
            ->when($request->search, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%")
                ->orWhere('phone', 'like', "%$s%")->orWhere('subject', 'like', "%$s%")))
            ->when($request->status === 'unread', fn ($q) => $q->where('is_read', false))
            ->latest()
            ->paginate(10);

        return response()->json($messages->toArray() + ['unread' => ContactMessage::where('is_read', false)->count()]);
    }

    public function read(ContactMessage $message): JsonResponse
    {
        $message->update(['is_read' => true]);

        return response()->json(['message' => 'Marked as read.']);
    }

    public function destroy(ContactMessage $message): JsonResponse
    {
        $message->delete();

        return response()->json(['message' => 'Message deleted.']);
    }
}
