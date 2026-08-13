<?php

namespace App\Http\Resources;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContactMessageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'name'         => $this->name,
            'email'        => $this->email,
            'phone'        => $this->phone,
            'subject'      => $this->subject,
            'message'      => $this->message,
            'status'       => $this->status,
            'status_label' => ContactMessage::STATUSES[$this->status]['label'] ?? $this->status,
            'status_badge' => ContactMessage::STATUSES[$this->status]['badge'] ?? 'gray',
            'admin_note'   => $this->admin_note,
            'ip'           => $this->ip,
            'created_at'   => $this->created_at?->toIso8601String(),
        ];
    }
}
