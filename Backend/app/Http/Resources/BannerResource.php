<?php

namespace App\Http\Resources;

use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BannerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'subtitle'    => $this->subtitle,
            'description' => $this->description,
            'image'       => Media::url($this->image),
            'cta_text'    => $this->cta_text,
            'cta_url'     => $this->cta_url,
            'sort_order'  => $this->sort_order,
            'is_active'   => (bool) $this->is_active,
        ];
    }
}
