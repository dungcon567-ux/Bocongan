<?php

namespace App\Support\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

trait HandlesDocumentUpload
{
    /**
     * Lưu tệp văn bản vào public/documents/.
     *
     * Khác với tệp đính kèm tố giác, văn bản pháp luật là tài liệu công khai
     * nên đặt ở thư mục web truy cập được để công dân tải trực tiếp.
     *
     * @return string|null Đường dẫn public (/documents/...) hoặc null nếu không có tệp
     */
    protected function uploadDocument(Request $request, string $field, int $maxSizeKB = 10240): ?string
    {
        if (! $request->hasFile($field)) {
            return null;
        }

        $request->validate([
            $field => [
                'file',
                'mimes:pdf,doc,docx,xls,xlsx',
                'mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'max:' . $maxSizeKB,
            ],
        ], [
            $field . '.mimes'     => 'Chỉ chấp nhận tệp PDF, DOC, DOCX, XLS, XLSX.',
            $field . '.mimetypes' => 'Loại tệp không hợp lệ (MIME mismatch).',
            $field . '.max'       => 'Kích thước tối đa ' . round($maxSizeKB / 1024, 1) . 'MB.',
        ]);

        $file = $request->file($field);

        $dir = public_path('documents');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'pdf');
        $name = time() . '_'
            . Str::lower(Str::random(6)) . '_'
            . Str::limit(Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)), 60, '')
            . '.' . $extension;

        $file->move($dir, $name);

        return '/documents/' . $name;
    }
}
