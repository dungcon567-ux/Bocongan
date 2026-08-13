<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web routes
|--------------------------------------------------------------------------
|
| Backend giờ chỉ phục vụ API (routes/api.php) và các tệp tĩnh trong public/
| (ảnh upload). Toàn bộ giao diện đã chuyển sang Frontend/ (Next.js).
|
*/

Route::get('/', fn () => response()->json([
    'name'    => config('app.name'),
    'service' => 'Bocongan API',
    'docs'    => url('/api/bootstrap'),
]));
