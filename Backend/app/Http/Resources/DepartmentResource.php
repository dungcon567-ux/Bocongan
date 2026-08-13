<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DepartmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'short_name'  => $this->short_name,
            'icon'        => $this->icon,
            'description' => $this->description,
            'website'     => $this->website,
            'phone'       => $this->phone,
            'sort_order'  => $this->sort_order,
            'is_active'   => (bool) $this->is_active,
        ];
    }
}
