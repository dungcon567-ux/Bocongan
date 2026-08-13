<?php

namespace App\Http\Controllers;

use App\Models\Hotline;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $hotlines = Hotline::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('contact', compact('hotlines'));
    }

    public function submit(Request $request): RedirectResponse
    {
        $request->validate([
            'name'    => 'required|string|max:120',
            'email'   => 'required|email|max:160',
            'phone'   => 'nullable|string|max:30',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:5000',
        ]);

        return back()->with('contact_success', 'Cảm ơn bạn đã gửi phản ánh, kiến nghị. Chúng tôi sẽ phản hồi trong thời gian sớm nhất.');
    }
}
