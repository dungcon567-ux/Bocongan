<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\SubscriberResource;
use App\Models\Subscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubscriberController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Subscriber::query();

        if (($s = trim((string) $request->input('s', ''))) !== '') {
            $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $s) . '%';
            $query->where('email', 'like', $like);
        }

        $subscribers = $query->orderByDesc('created_at')
            ->paginate(min((int) $request->input('per_page', 30), 100));

        return response()->json(
            SubscriberResource::collection($subscribers)->response()->getData(true)
        );
    }

    public function destroy(Subscriber $subscriber): JsonResponse
    {
        $subscriber->delete();

        return response()->json(['message' => 'Đã huỷ đăng ký.']);
    }

    public function export(): StreamedResponse
    {
        $filename = 'subscribers-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputs($out, "\xEF\xBB\xBF"); // BOM UTF-8 để Excel đọc đúng tiếng Việt
            fputcsv($out, ['Email', 'Tên', 'Trạng thái', 'Đăng ký lúc']);

            Subscriber::orderByDesc('created_at')->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $r) {
                    fputcsv($out, [
                        $r->email,
                        $r->name,
                        $r->is_active ? 'Hoạt động' : 'Tắt',
                        $r->created_at?->format('Y-m-d H:i'),
                    ]);
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
