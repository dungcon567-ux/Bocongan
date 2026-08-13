<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ContactMessageResource;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = ContactMessage::query();

        if (($s = trim((string) $request->input('s', ''))) !== '') {
            $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $s) . '%';
            $query->where(fn ($w) => $w->where('subject', 'like', $like)
                ->orWhere('name', 'like', $like)
                ->orWhere('email', 'like', $like));
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $items = $query->orderByDesc('created_at')
            ->paginate(min((int) $request->input('per_page', 20), 100));

        return response()->json(
            ContactMessageResource::collection($items)->response()->getData(true)
        );
    }

    public function show(ContactMessage $contactMessage): JsonResponse
    {
        return response()->json(['data' => new ContactMessageResource($contactMessage)]);
    }

    public function update(Request $request, ContactMessage $contactMessage): JsonResponse
    {
        $contactMessage->update($request->validate([
            'status'     => 'required|in:' . implode(',', array_keys(ContactMessage::STATUSES)),
            'admin_note' => 'nullable|string|max:2000',
        ]));

        return response()->json([
            'message' => 'Đã cập nhật trạng thái.',
            'data'    => new ContactMessageResource($contactMessage->fresh()),
        ]);
    }

    public function destroy(ContactMessage $contactMessage): JsonResponse
    {
        $contactMessage->delete();

        return response()->json(['message' => 'Đã xoá.']);
    }
}
