<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::orderBy('sort_order')->paginate(20);
        return view('admin.services.index', compact('services'));
    }

    public function create(): View
    {
        return view('admin.services.form', ['service' => new Service()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
        Service::create($data);
        return redirect()->route('admin.services.index')->with('success', 'Đã tạo dịch vụ.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $service->update($this->validateData($request));
        return redirect()->route('admin.services.index')->with('success', 'Đã cập nhật.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();
        return back()->with('success', 'Đã xoá.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'name'        => 'required|string|max:255',
            'slug'        => 'nullable|string|max:255',
            'icon'        => 'nullable|string|max:80',
            'color'       => 'nullable|string|max:20',
            'description' => 'nullable|string|max:1000',
            'url'         => 'nullable|string|max:500',
            'sort_order'  => 'nullable|integer',
            'is_active'   => 'sometimes|boolean',
        ]) + ['is_active' => $request->boolean('is_active')];
    }
}
