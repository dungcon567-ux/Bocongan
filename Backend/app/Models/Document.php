<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'number', 'type', 'title', 'summary', 'issuer',
        'issued_date', 'effective_date', 'status', 'field',
        'file_url', 'downloads', 'is_featured',
    ];

    protected $casts = [
        'issued_date'    => 'date',
        'effective_date' => 'date',
        'is_featured'    => 'boolean',
    ];

    public const TYPES = [
        'nghi_dinh'   => 'Nghị định',
        'thong_tu'    => 'Thông tư',
        'quyet_dinh'  => 'Quyết định',
        'cong_van'    => 'Công văn',
        'chi_thi'     => 'Chỉ thị',
        'ke_hoach'    => 'Kế hoạch',
        'thong_bao'   => 'Thông báo',
        'luat'        => 'Luật',
    ];

    public const STATUSES = [
        'hieu_luc'      => ['label' => 'Còn hiệu lực', 'badge' => 'green'],
        'het_hieu_luc'  => ['label' => 'Hết hiệu lực', 'badge' => 'gray'],
        'du_thao'       => ['label' => 'Dự thảo', 'badge' => 'yellow'],
    ];

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status]['label'] ?? $this->status;
    }
}
