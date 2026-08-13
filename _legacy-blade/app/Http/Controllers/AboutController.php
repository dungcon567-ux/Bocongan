<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Leader;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        $minister = Leader::where('is_active', true)
            ->orderBy('sort_order')
            ->first();

        $deputyMinisters = Leader::where('is_active', true)
            ->where('id', '!=', $minister?->id)
            ->orderBy('sort_order')
            ->get();

        $departments = Department::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('about', compact('minister', 'deputyMinisters', 'departments'));
    }
}
