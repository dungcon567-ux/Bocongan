<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leader extends Model
{
    protected $fillable = [
        'full_name', 'rank', 'position', 'avatar', 'year_of_birth',
        'hometown', 'ethnicity', 'biography', 'party_position',
        'sort_order', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
