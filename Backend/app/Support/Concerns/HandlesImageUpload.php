<?php

namespace App\Support\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

trait HandlesImageUpload
{
    /**
     * Validate và lưu ảnh upload an toàn.
     *
     * @param  string $field      Tên input file
     * @param  string $subdir     Thư mục con trong public/images/
     * @param  int    $maxSizeKB  Kích thước tối đa (KB), mặc định 5MB
     * @return string|null        Đường dẫn public (/images/...) hoặc null nếu không có tệp
     */
    protected function uploadImage(Request $request, string $field, string $subdir, int $maxSizeKB = 5120): ?string
    {
        if (! $request->hasFile($field)) {
            return null;
        }

        $request->validate([
            $field => [
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp,gif,svg',
                'mimetypes:image/jpeg,image/png,image/webp,image/gif,image/svg+xml',
                'max:' . $maxSizeKB,
            ],
        ], [
            $field . '.image'     => 'Tệp tải lên phải là ảnh.',
            $field . '.mimes'     => 'Chỉ chấp nhận ảnh: jpg, jpeg, png, webp, gif, svg.',
            $field . '.mimetypes' => 'Loại tệp không hợp lệ (MIME mismatch).',
            $field . '.max'       => 'Kích thước tối đa ' . round($maxSizeKB / 1024, 1) . 'MB.',
        ]);

        $file = $request->file($field);

        $dir = public_path('images/' . trim($subdir, '/'));
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg');
        $name = time() . '_'
            . Str::lower(Str::random(6)) . '_'
            . Str::limit(Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)), 50, '')
            . '.' . $extension;

        $file->move($dir, $name);

        return '/images/' . trim($subdir, '/') . '/' . $name;
    }
}
