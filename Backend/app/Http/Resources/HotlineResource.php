<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HotlineResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'phone'       => $this->phone,
            'icon'        => $this->icon,
            'color'       => $this->color,
            'description' => $this->description,
            'sort_order'  => $this->sort_order,
            'is_active'   => (bool) $this->is_active,
        ];
    }
}
