<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotline;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HotlineController extends Controller
{
    public function index(): View
    {
        $hotlines = Hotline::orderBy('sort_order')->paginate(20);
        return view('admin.hotlines.index', compact('hotlines'));
    }

    public function create(): View
    {
        return view('admin.hotlines.form', ['hotline' => new Hotline()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Hotline::create($this->validateData($request));
        return redirect()->route('admin.hotlines.index')->with('success', 'Đã tạo đường dây nóng.');
    }

    public function edit(Hotline $hotline): View
    {
        return view('admin.hotlines.form', compact('hotline'));
    }

    public function update(Request $request, Hotline $hotline): RedirectResponse
    {
        $hotline->update($this->validateData($request));
        return redirect()->route('admin.hotlines.index')->with('success', 'Đã cập nhật.');
    }

    public function destroy(Hotline $hotline): RedirectResponse
    {
        $hotline->delete();
        return back()->with('success', 'Đã xoá.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'name'        => 'required|string|max:200',
            'phone'       => 'required|string|max:50',
            'icon'        => 'nullable|string|max:80',
            'color'       => 'nullable|string|max:20',
            'description' => 'nullable|string|max:1000',
            'sort_order'  => 'nullable|integer',
            'is_active'   => 'sometimes|boolean',
        ]) + ['is_active' => $request->boolean('is_active')];
    }
}
