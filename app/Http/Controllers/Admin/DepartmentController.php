<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(): View
    {
        $departments = Department::orderBy('sort_order')->paginate(20);
        return view('admin.departments.index', compact('departments'));
    }

    public function create(): View
    {
        return view('admin.departments.form', ['department' => new Department()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Department::create($this->validateData($request));
        return redirect()->route('admin.departments.index')->with('success', 'Đã tạo đơn vị.');
    }

    public function edit(Department $department): View
    {
        return view('admin.departments.form', compact('department'));
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $department->update($this->validateData($request));
        return redirect()->route('admin.departments.index')->with('success', 'Đã cập nhật.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        $department->delete();
        return back()->with('success', 'Đã xoá.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'name'        => 'required|string|max:255',
            'short_name'  => 'nullable|string|max:50',
            'icon'        => 'nullable|string|max:80',
            'description' => 'nullable|string|max:1000',
            'website'     => 'nullable|string|max:255',
            'phone'       => 'nullable|string|max:50',
            'sort_order'  => 'nullable|integer',
            'is_active'   => 'sometimes|boolean',
        ]) + ['is_active' => $request->boolean('is_active')];
    }
}
