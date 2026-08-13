<?php

namespace App\Http\Middleware;

use App\Models\Visit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Đếm lượt truy cập.
 *
 * Ở kiến trúc tách FE/BE, mỗi lần Next.js render một trang công khai nó gọi
 * đúng một lần `GET /api/bootstrap` để lấy dữ liệu header/footer. Vì vậy chỉ
 * đếm trên endpoint đó — tương ứng 1 lượt xem trang, không bị cộng trùng khi
 * một trang gọi nhiều endpoint.
 */
class TrackVisits
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('GET') && $request->is('api/bootstrap')) {
            try {
                Visit::track($request->ip());
            } catch (\Throwable $e) {
                Log::warning('Visit tracking failed', [
                    'message' => $e->getMessage(),
                    'url'     => $request->fullUrl(),
                ]);
            }
        }

        return $next($request);
    }
}
