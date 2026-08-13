<?php

/*
|--------------------------------------------------------------------------
| Cross-Origin Resource Sharing (CORS)
|--------------------------------------------------------------------------
|
| Frontend (Next.js) chạy ở origin khác Backend nên trình duyệt bắt buộc
| kiểm tra CORS cho các request gọi từ phía client. Khai báo danh sách origin
| được phép qua biến môi trường FRONTEND_URL (nhiều origin ngăn bằng dấu phẩy).
|
*/

$origins = array_values(array_filter(array_map(
    'trim',
    explode(',', (string) env('FRONTEND_URL', 'http://localhost:3000'))
)));

return [

    'paths' => ['api/*', 'up'],

    'allowed_methods' => ['*'],

    'allowed_origins' => $origins,

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    // Cần cho tải CSV danh sách người đăng ký từ khu quản trị
    'exposed_headers' => ['Content-Disposition'],

    'max_age' => 3600,

    // Dùng Bearer token (Sanctum personal access token), không dùng cookie
    'supports_credentials' => false,

];
