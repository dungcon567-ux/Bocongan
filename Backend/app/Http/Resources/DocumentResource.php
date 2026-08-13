<?php

namespace App\Http\Resources;

use App\Models\Document;
use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DocumentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'number'         => $this->number,
            'type'           => $this->type,
            'type_label'     => Document::TYPES[$this->type] ?? $this->type,
            'title'          => $this->title,
            'summary'        => $this->summary,
            'issuer'         => $this->issuer,
            'issued_date'    => $this->issued_date?->toDateString(),
            'effective_date' => $this->effective_date?->toDateString(),
            'status'         => $this->status,
            'status_label'   => Document::STATUSES[$this->status]['label'] ?? $this->status,
            'status_badge'   => Document::STATUSES[$this->status]['badge'] ?? 'gray',
            'field'          => $this->field,
            'file_url'       => Media::url($this->file_url),
            'downloads'      => (int) $this->downloads,
            'is_featured'    => (bool) $this->is_featured,
            'updated_at'     => $this->updated_at?->toIso8601String(),
        ];
    }
}
