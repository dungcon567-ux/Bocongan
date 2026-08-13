<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactMessage extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'email', 'phone', 'subject', 'message',
        'status', 'admin_note', 'ip', 'user_agent',
    ];

    public const STATUSES = [
        'moi'          => ['label' => 'Mới nhận',     'badge' => 'yellow'],
        'dang_xu_ly'   => ['label' => 'Đang xử lý',   'badge' => 'blue'],
        'da_phan_hoi'  => ['label' => 'Đã phản hồi',  'badge' => 'green'],
        'huy'          => ['label' => 'Huỷ',          'badge' => 'gray'],
    ];

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status]['label'] ?? $this->status;
    }
}
