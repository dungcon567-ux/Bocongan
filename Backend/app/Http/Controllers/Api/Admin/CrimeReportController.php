<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\CrimeReportResource;
use App\Models\CrimeReport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CrimeReportController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = CrimeReport::query();

        if (($s = trim((string) $request->input('s', ''))) !== '') {
            $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $s) . '%';
            $query->where(fn ($w) => $w->where('subject', 'like', $like)->orWhere('case_no', 'like', $like));
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $reports = $query->orderByDesc('created_at')
            ->paginate(min((int) $request->input('per_page', 20), 100));

        return response()->json(
            CrimeReportResource::collection($reports)->response()->getData(true)
        );
    }

    public function show(CrimeReport $crimeReport): JsonResponse
    {
        return response()->json(['data' => new CrimeReportResource($crimeReport)]);
    }

    public function update(Request $request, CrimeReport $crimeReport): JsonResponse
    {
        $crimeReport->update($request->validate([
            'status'     => 'required|in:moi,dang_xu_ly,da_xu_ly,huy',
            'admin_note' => 'nullable|string|max:2000',
        ]));

        return response()->json([
            'message' => 'Đã cập nhật trạng thái.',
            'data'    => new CrimeReportResource($crimeReport->fresh()),
        ]);
    }

    public function destroy(CrimeReport $crimeReport): JsonResponse
    {
        $crimeReport->delete();

        return response()->json(['message' => 'Đã xoá.']);
    }

    /**
     * Tải tệp đính kèm. Tệp nằm ngoài thư mục public nên chỉ đến được qua
     * endpoint này — đã qua auth:sanctum + api.admin.
     *
     * Tham chiếu bằng chỉ số trong mảng, không nhận đường dẫn từ client,
     * nên không thể lợi dụng để đọc tệp khác trên máy chủ.
     */
    public function downloadAttachment(CrimeReport $crimeReport, int $index): StreamedResponse
    {
        $attachment = ($crimeReport->attachments ?? [])[$index] ?? null;

        abort_if(! $attachment || empty($attachment['path']), 404, 'Không tìm thấy tệp đính kèm.');
        abort_unless(Storage::disk('local')->exists($attachment['path']), 404, 'Tệp không còn trên máy chủ.');

        return Storage::disk('local')->download(
            $attachment['path'],
            $attachment['name'] ?? basename($attachment['path'])
        );
    }
}
