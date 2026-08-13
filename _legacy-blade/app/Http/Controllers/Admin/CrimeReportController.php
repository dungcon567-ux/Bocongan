<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CrimeReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CrimeReportController extends Controller
{
    public function index(Request $request): View
    {
        $q = CrimeReport::query();
        if ($s = $request->input('s')) $q->where(fn ($w) => $w->where('subject', 'like', "%{$s}%")->orWhere('case_no', 'like', "%{$s}%"));
        if ($st = $request->input('status')) $q->where('status', $st);
        $reports = $q->orderByDesc('created_at')->paginate(20)->withQueryString();
        return view('admin.crime-reports.index', compact('reports'));
    }

    public function edit(CrimeReport $crimeReport): View
    {
        return view('admin.crime-reports.show', ['report' => $crimeReport]);
    }

    public function update(Request $request, CrimeReport $crimeReport): RedirectResponse
    {
        $crimeReport->update($request->validate([
            'status'     => 'required|in:moi,dang_xu_ly,da_xu_ly,huy',
            'admin_note' => 'nullable|string|max:2000',
        ]));
        return back()->with('success', 'Đã cập nhật trạng thái.');
    }

    public function destroy(CrimeReport $crimeReport): RedirectResponse
    {
        $crimeReport->delete();
        return redirect()->route('admin.crime-reports.index')->with('success', 'Đã xoá.');
    }
}
