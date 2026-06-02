<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => 'required|email|max:160',
            'name'  => 'nullable|string|max:120',
        ]);

        $existing = Subscriber::where('email', $data['email'])->first();

        if ($existing && $existing->is_active) {
            return back()->with('newsletter_info', 'Email này đã đăng ký nhận tin từ trước. Cảm ơn bạn!');
        }

        Subscriber::updateOrCreate(
            ['email' => $data['email']],
            [
                'name' => $data['name'] ?? ($existing->name ?? null),
                'is_active' => true,
                'confirmed_at' => now(),
                'ip' => $request->ip(),
            ]
        );

        return back()->with('newsletter_success', 'Đã đăng ký nhận tin thành công. Cảm ơn bạn!');
    }
}
