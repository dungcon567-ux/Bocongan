<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Reject requests with Content-Length exceeding cap.
 * Laravel-level defense vs over-permissive PHP upload_max_filesize / post_max_size.
 *
 * Cap defaults to 12 MB (1 MB headroom on top of 10 MB file).
 * Skip if request has no body (GET, HEAD).
 */
class LimitUploadSize
{
    /** Maximum allowed Content-Length in bytes (12 MB). */
    public const MAX_BYTES = 12 * 1024 * 1024;

    public function handle(Request $request, Closure $next): Response
    {
        // Only enforce on body-bearing methods
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH'], true)) {
            $contentLength = (int) $request->server('CONTENT_LENGTH', 0);

            if ($contentLength > self::MAX_BYTES) {
                abort(
                    413,
                    'Dữ liệu gửi quá lớn. Tối đa ' . round(self::MAX_BYTES / 1048576, 0) . 'MB.'
                );
            }
        }

        return $next($request);
    }
}
