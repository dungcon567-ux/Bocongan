<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CrimeReport;
use App\Support\Concerns\HandlesPrivateUpload;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CrimeReportController extends Controller
{
    use HandlesPrivateUpload;

    /** Tối đa 3 tệp, mỗi tệp 3MB — nằm gọn dưới trần 12MB của LimitUploadSize. */
    private const MAX_FILES = 3;

    private const MAX_FILE_KB = 3072;

    /** Danh mục + trạng thái + giới hạn tệp để FE dựng form mà không hard-code. */
    public function meta(): JsonResponse
    {
        return response()->json([
            'categories'  => CrimeReport::CATEGORIES,
            'statuses'    => CrimeReport::STATUSES,
            'attachments' => [
                'max_files'   => self::MAX_FILES,
                'max_file_kb' => self::MAX_FILE_KB,
                'accept'      => ['jpg', 'jpeg', 'png', 'webp', 'pdf'],
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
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
            'attachments'      => 'sometimes|array|max:' . self::MAX_FILES,
            'attachments.*'    => [
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'mimetypes:image/jpeg,image/png,image/webp,application/pdf',
                'max:' . self::MAX_FILE_KB,
            ],
        ], [
            'attachments.max'       => 'Chỉ được đính kèm tối đa ' . self::MAX_FILES . ' tệp.',
            'attachments.*.mimes'   => 'Chỉ chấp nhận tệp JPG, PNG, WEBP hoặc PDF.',
            'attachments.*.mimetypes' => 'Loại tệp không hợp lệ.',
            'attachments.*.max'     => 'Mỗi tệp tối đa ' . round(self::MAX_FILE_KB / 1024, 1) . 'MB.',
        ]);

        $data['anonymous'] = $request->boolean('anonymous');
        if ($data['anonymous']) {
            $data['reporter_name'] = $data['reporter_phone'] = $data['reporter_email'] = $data['reporter_address'] = null;
        }

        $data['case_no']    = 'BCA-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
        $data['status']     = 'moi';
        $data['ip']         = $request->ip();
        $data['user_agent'] = substr($request->userAgent() ?? '', 0, 250);

        // Lưu vào ổ đĩa riêng tư, đặt theo mã hồ sơ để dễ đối chiếu.
        $data['attachments'] = $request->hasFile('attachments')
            ? $this->storePrivateFiles($request->file('attachments'), 'crime-reports/' . $data['case_no'])
            : [];

        unset($data['attachments.*']);

        $report = CrimeReport::create($data);

        return response()->json([
            'message' => 'Đã tiếp nhận tin báo.',
            'case_no' => $report->case_no,
        ], 201);
    }

    /**
     * Tra cứu tin báo theo mã. Chỉ trả về thông tin không nhạy cảm —
     * không lộ nội dung, người tố giác, IP hay tệp đính kèm.
     */
    public function lookup(string $caseNo): JsonResponse
    {
        $report = CrimeReport::where('case_no', $caseNo)->first();

        if (! $report) {
            return response()->json(['message' => 'Không tìm thấy tin báo với mã này.'], 404);
        }

        return response()->json([
            'case_no'        => $report->case_no,
            'subject'        => $report->subject,
            'category_label' => CrimeReport::CATEGORIES[$report->category] ?? $report->category,
            'status'         => $report->status,
            'status_label'   => CrimeReport::STATUSES[$report->status]['label'] ?? $report->status,
            'status_badge'   => CrimeReport::STATUSES[$report->status]['badge'] ?? 'gray',
            'created_at'     => $report->created_at?->toIso8601String(),
        ]);
    }
}
