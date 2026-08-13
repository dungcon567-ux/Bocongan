<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Backend chỉ trả JSON nên không cần cấu hình phân trang cho Blade nữa.
        // Locale vẫn cần để Carbon sinh nhãn ngày tiếng Việt cho biểu đồ dashboard.
        Carbon::setLocale(config('app.locale', 'vi'));
    }
}
