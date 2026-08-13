<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Support\Concerns\HandlesDocumentUpload;
use App\Support\Concerns\HandlesImageUpload;
use App\Support\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Upload tách riêng khỏi CRUD: FE gửi multipart tới đây, nhận đường dẫn rồi
 * mới submit form CRUD dưới dạng JSON thuần.
 */
class UploadController extends Controller
{
    use HandlesImageUpload;
    use HandlesDocumentUpload;

    /** Thư mục con hợp lệ cho ảnh — chặn path traversal. */
    private const FOLDERS = ['posts', 'banners', 'leaders', 'documents', 'misc'];

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'folder' => 'required|in:' . implode(',', self::FOLDERS),
            'file'   => 'required|file',
        ]);

        $path = $this->uploadImage($request, 'file', $request->input('folder'));

        if (! $path) {
            throw ValidationException::withMessages(['file' => 'Không nhận được tệp tải lên.']);
        }

        return response()->json([
            'path' => $path,               // dạng /images/posts/xxx.jpg — lưu vào DB
            'url'  => Media::url($path),   // URL tuyệt đối để xem trước
        ], 201);
    }

    /** Tải lên tệp văn bản (PDF/DOC/XLS) cho mục Văn bản pháp luật. */
    public function storeDocument(Request $request): JsonResponse
    {
        $request->validate(['file' => 'required|file']);

        $path = $this->uploadDocument($request, 'file');

        if (! $path) {
            throw ValidationException::withMessages(['file' => 'Không nhận được tệp tải lên.']);
        }

        return response()->json([
            'path' => $path,
            'url'  => Media::url($path),
        ], 201);
    }
}
