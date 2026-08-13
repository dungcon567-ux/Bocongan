<?php

namespace App\Support\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HandlesPrivateUpload
{
    /**
     * Lưu tệp vào ổ đĩa riêng tư (storage/app/private) — KHÔNG truy cập được
     * qua URL. Dùng cho tệp đính kèm tin báo tố giác: đây là chứng cứ, không
     * được để lộ cho người ngoài dù có đoán đúng đường dẫn.
     *
     * @param  UploadedFile[] $files
     * @return array<int, array{path:string,name:string,size:int,mime:string}>
     */
    protected function storePrivateFiles(array $files, string $subdir): array
    {
        $stored = [];

        foreach ($files as $file) {
            if (! $file instanceof UploadedFile || ! $file->isValid()) {
                continue;
            }

            $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'bin');
            $name = time() . '_' . Str::lower(Str::random(6)) . '.' . $extension;

            $path = Storage::disk('local')->putFileAs(trim($subdir, '/'), $file, $name);

            $stored[] = [
                'path' => $path,
                // Giữ tên gốc để cán bộ xử lý nhận ra tệp, nhưng không dùng làm tên lưu.
                'name' => Str::limit($file->getClientOriginalName(), 120, ''),
                'size' => $file->getSize(),
                'mime' => $file->getMimeType(),
            ];
        }

        return $stored;
    }
}
