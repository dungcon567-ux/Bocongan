<?php

namespace App\Http\Resources;

use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Bản rút gọn dùng cho danh sách / card. Không kèm `content`. */
class PostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'title'        => $this->title,
            'slug'         => $this->slug,
            'thumbnail'    => Media::url($this->thumbnail),
            'excerpt'      => $this->excerpt,
            'author'       => $this->author,
            'views'        => (int) $this->views,
            'is_featured'  => (bool) $this->is_featured,
            'is_hot'       => (bool) $this->is_hot,
            'published_at' => $this->published_at?->toIso8601String(),
            'updated_at'   => $this->updated_at?->toIso8601String(),
            'category'     => new CategoryResource($this->whenLoaded('category')),
        ];
    }
}
