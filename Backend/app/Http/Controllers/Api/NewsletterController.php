<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => 'required|email|max:160',
            'name'  => 'nullable|string|max:120',
        ]);

        $existing = Subscriber::where('email', $data['email'])->first();

        if ($existing && $existing->is_active) {
            return response()->json([
                'status'  => 'already',
                'message' => 'Email này đã đăng ký nhận tin từ trước. Cảm ơn bạn!',
            ]);
        }

        Subscriber::updateOrCreate(
            ['email' => $data['email']],
            [
                'name'         => $data['name'] ?? ($existing->name ?? null),
                'is_active'    => true,
                'confirmed_at' => now(),
                'ip'           => $request->ip(),
            ]
        );

        return response()->json([
            'status'  => 'subscribed',
            'message' => 'Đã đăng ký nhận tin thành công. Cảm ơn bạn!',
        ]);
    }
}
