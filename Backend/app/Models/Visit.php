<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Visit extends Model
{
    protected $fillable = ['date', 'count', 'unique_visitors'];

    protected $casts = ['date' => 'date'];

    public static function track(?string $ip = null): void
    {
        $today = Carbon::today();
        $row = static::firstOrCreate(['date' => $today], ['count' => 0, 'unique_visitors' => 0]);
        $row->increment('count');
    }

    public static function summary(): array
    {
        return [
            'today'  => (int) static::whereDate('date', today())->value('count'),
            'week'   => (int) static::where('date', '>=', now()->startOfWeek())->sum('count'),
            'month'  => (int) static::where('date', '>=', now()->startOfMonth())->sum('count'),
            'total'  => (int) static::sum('count'),
            'online' => 1, // simple - can be enhanced via cache later
        ];
    }
}
