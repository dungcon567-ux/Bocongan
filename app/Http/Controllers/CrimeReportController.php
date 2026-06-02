<?php

namespace App\Http\Controllers;

use App\Models\CrimeReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CrimeReportController extends Controller
{
    public function create(): View
    {
        return view('crime-reports.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category'         => 'required|in:' . implode(',', array_keys(CrimeReport::CATEGORIES)),
            'subject'          => 'required|string|max:200',
            'content'          => 'required|string|max:5000',
            'location'         => 'nullable|string|max:255',
            'happened_at'      => 'nullable|date',
            'reporter_name'    => 'nullable|string|max:120',
            'reporter_phone'   => 'nullable|string|max:30',
            'reporter_email'   => 'nullable|email|max:160',
            'reporter_address' => 'nullable|string|max:255',
            'anonymous'        => 'sometimes|boolean',
        ]);

        $data['anonymous']  = $request->boolean('anonymous');
        if ($data['anonymous']) {
            $data['reporter_name'] = $data['reporter_phone'] = $data['reporter_email'] = $data['reporter_address'] = null;
        }
        $data['case_no']    = 'BCA-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
        $data['status']     = 'moi';
        $data['ip']         = $request->ip();
        $data['user_agent'] = substr($request->userAgent() ?? '', 0, 250);

        $report = CrimeReport::create($data);

        return redirect()->route('crime-reports.success', ['case' => $report->case_no])->with('success', 'Đã tiếp nhận tin báo.');
    }

    public function success(Request $request): View
    {
        $caseNo = $request->query('case');
        $report = $caseNo ? CrimeReport::where('case_no', $caseNo)->first() : null;
        return view('crime-reports.success', compact('report'));
    }
}
