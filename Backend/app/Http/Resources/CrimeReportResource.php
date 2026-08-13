<?php

namespace App\Http\Resources;

use App\Models\CrimeReport;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Dùng cho khu quản trị. Endpoint công khai chỉ trả về case_no + status
 * (xem PublicCrimeReportController) — không lộ thông tin người tố giác.
 */
class CrimeReportResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'case_no'          => $this->case_no,
            'category'         => $this->category,
            'category_label'   => CrimeReport::CATEGORIES[$this->category] ?? $this->category,
            'subject'          => $this->subject,
            'content'          => $this->content,
            'location'         => $this->location,
            'happened_at'      => $this->happened_at?->toIso8601String(),
            'anonymous'        => (bool) $this->anonymous,
            'reporter_name'    => $this->reporter_name,
            'reporter_phone'   => $this->reporter_phone,
            'reporter_email'   => $this->reporter_email,
            'reporter_address' => $this->reporter_address,
            // Chỉ trả siêu dữ liệu — tệp nằm ở ổ đĩa riêng tư, tải qua endpoint có xác thực.
            'attachments'      => collect($this->attachments ?? [])
                ->values()
                ->map(fn ($a, $i) => [
                    'index' => $i,
                    'name'  => $a['name'] ?? "tep-{$i}",
                    'size'  => $a['size'] ?? null,
                    'mime'  => $a['mime'] ?? null,
                ]),
            'status'           => $this->status,
            'status_label'     => CrimeReport::STATUSES[$this->status]['label'] ?? $this->status,
            'status_badge'     => CrimeReport::STATUSES[$this->status]['badge'] ?? 'gray',
            'admin_note'       => $this->admin_note,
            'ip'               => $this->ip,
            'user_agent'       => $this->user_agent,
            'created_at'       => $this->created_at?->toIso8601String(),
        ];
    }
}
