<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Leader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaderController extends Controller
{
    use HandlesImageUpload;

    public function index(): View
    {
        $leaders = Leader::orderBy('sort_order')->paginate(20);
        return view('admin.leaders.index', compact('leaders'));
    }

    public function create(): View
    {
        return view('admin.leaders.form', ['leader' => new Leader()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['avatar'] = $this->uploadImage($request, 'avatar_file', 'leaders') ?? $data['avatar'] ?? null;
        Leader::create($data);
        return redirect()->route('admin.leaders.index')->with('success', 'Đã thêm lãnh đạo.');
    }

    public function edit(Leader $leader): View
    {
        return view('admin.leaders.form', compact('leader'));
    }

    public function update(Request $request, Leader $leader): RedirectResponse
    {
        $data = $this->validateData($request);
        if ($file = $this->uploadImage($request, 'avatar_file', 'leaders')) {
            $data['avatar'] = $file;
        }
        $leader->update($data);
        return redirect()->route('admin.leaders.index')->with('success', 'Đã cập nhật.');
    }

    public function destroy(Leader $leader): RedirectResponse
    {
        $leader->delete();
        return back()->with('success', 'Đã xoá.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'full_name'      => 'required|string|max:200',
            'rank'           => 'required|string|max:80',
            'position'       => 'required|string|max:200',
            'avatar'         => 'nullable|string|max:500',
            'year_of_birth'  => 'nullable|integer|min:1900|max:2100',
            'hometown'       => 'nullable|string|max:200',
            'ethnicity'      => 'nullable|string|max:50',
            'biography'      => 'nullable|string|max:3000',
            'party_position' => 'nullable|string|max:500',
            'sort_order'     => 'nullable|integer',
            'is_active'      => 'sometimes|boolean',
        ]) + ['is_active' => $request->boolean('is_active')];
    }

}
