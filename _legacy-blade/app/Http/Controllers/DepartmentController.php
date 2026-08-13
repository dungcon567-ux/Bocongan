<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(): View
    {
        $departments = Department::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('departments', compact('departments'));
    }
}
