<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CrimeReport extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'case_no', 'category', 'subject', 'content', 'location', 'happened_at',
        'reporter_name', 'reporter_phone', 'reporter_email', 'reporter_address',
        'anonymous', 'attachments', 'status', 'admin_note', 'ip', 'user_agent',
    ];

    protected $casts = [
        'happened_at' => 'datetime',
        'anonymous'   => 'boolean',
        'attachments' => 'array',
    ];

    public const CATEGORIES = [
        'lua-dao'        => 'Lừa đảo qua mạng',
        'trom-cuop'      => 'Trộm cắp, cướp giật',
        'ma-tuy'         => 'Ma tuý',
        'giao-thong'     => 'Vi phạm giao thông',
        'toi-pham-mang'  => 'Tội phạm công nghệ cao',
        'an-ninh'        => 'An ninh trật tự',
        'khac'           => 'Khác',
    ];

    public const STATUSES = [
        'moi'         => ['label' => 'Mới tiếp nhận', 'badge' => 'yellow'],
        'dang_xu_ly'  => ['label' => 'Đang xử lý',     'badge' => 'blue'],
        'da_xu_ly'    => ['label' => 'Đã xử lý',       'badge' => 'green'],
        'huy'         => ['label' => 'Huỷ',            'badge' => 'gray'],
    ];

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status]['label'] ?? $this->status;
    }
}
