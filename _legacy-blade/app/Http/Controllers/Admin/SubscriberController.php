<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubscriberController extends Controller
{
    public function index(Request $request): View
    {
        $q = Subscriber::query();
        if ($s = $request->input('s')) $q->where('email', 'like', "%{$s}%");
        $subscribers = $q->orderByDesc('created_at')->paginate(30)->withQueryString();
        return view('admin.subscribers.index', compact('subscribers'));
    }

    public function destroy(Subscriber $subscriber): RedirectResponse
    {
        $subscriber->delete();
        return back()->with('success', 'Đã huỷ đăng ký.');
    }

    public function export(): StreamedResponse
    {
        $filename = 'subscribers-' . now()->format('Ymd-His') . '.csv';
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputs($out, "\xEF\xBB\xBF"); // BOM UTF-8
            fputcsv($out, ['Email', 'Tên', 'Trạng thái', 'Đăng ký lúc']);
            Subscriber::orderByDesc('created_at')->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $r) {
                    fputcsv($out, [$r->email, $r->name, $r->is_active ? 'Hoạt động' : 'Tắt', $r->created_at?->format('Y-m-d H:i')]);
                }
            });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
