<?php

namespace App\Support;

class Media
{
    /**
     * Đổi đường dẫn ảnh/file lưu trong DB thành URL tuyệt đối.
     *
     * DB đang lưu dạng "/images/posts/abc.jpg" (tương đối với public/).
     * Frontend chạy ở origin khác nên bắt buộc phải trả URL tuyệt đối.
     */
    public static function url(?string $path): ?string
    {
        if ($path === null || trim($path) === '') {
            return null;
        }

        $path = trim($path);

        // Đã là URL tuyệt đối hoặc data URI → giữ nguyên
        if (preg_match('#^(https?:)?//#i', $path) || str_starts_with($path, 'data:')) {
            return $path;
        }

        return rtrim(config('app.url'), '/') . '/' . ltrim($path, '/');
    }
}
