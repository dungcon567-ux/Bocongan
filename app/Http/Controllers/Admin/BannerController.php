<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BannerController extends Controller
{
    use HandlesImageUpload;

    public function index(): View
    {
        $banners = Banner::orderBy('sort_order')->paginate(20);
        return view('admin.banners.index', compact('banners'));
    }

    public function create(): View
    {
        return view('admin.banners.form', ['banner' => new Banner()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['image'] = $this->uploadImage($request, 'image_file', 'banners') ?? $data['image'] ?? null;
        Banner::create($data);
        return redirect()->route('admin.banners.index')->with('success', 'Đã tạo banner.');
    }

    public function edit(Banner $banner): View
    {
        return view('admin.banners.form', compact('banner'));
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $data = $this->validateData($request);
        if ($file = $this->uploadImage($request, 'image_file', 'banners')) {
            $data['image'] = $file;
        }
        $banner->update($data);
        return redirect()->route('admin.banners.index')->with('success', 'Đã cập nhật.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $banner->delete();
        return back()->with('success', 'Đã xoá.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'title'       => 'required|string|max:255',
            'subtitle'    => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image'       => 'nullable|string|max:500',
            'cta_text'    => 'nullable|string|max:80',
            'cta_url'     => 'nullable|string|max:500',
            'sort_order'  => 'nullable|integer',
            'is_active'   => 'sometimes|boolean',
        ]) + ['is_active' => $request->boolean('is_active')];
    }

}
