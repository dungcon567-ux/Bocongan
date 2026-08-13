<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

/** Bản đầy đủ cho trang chi tiết — thêm `content`. */
class PostDetailResource extends PostResource
{
    public function toArray(Request $request): array
    {
        return parent::toArray($request) + [
            'content'     => $this->content,
            'category_id' => $this->category_id,
            'created_at'  => $this->created_at?->toIso8601String(),
        ];
    }
}
