<?php

namespace App\Http\Resources;

use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LeaderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'full_name'      => $this->full_name,
            'rank'           => $this->rank,
            'position'       => $this->position,
            'avatar'         => Media::url($this->avatar),
            'year_of_birth'  => $this->year_of_birth,
            'hometown'       => $this->hometown,
            'ethnicity'      => $this->ethnicity,
            'biography'      => $this->biography,
            'party_position' => $this->party_position,
            'sort_order'     => $this->sort_order,
            'is_active'      => (bool) $this->is_active,
        ];
    }
}
