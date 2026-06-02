<?php

namespace App\Http\Middleware;

use App\Models\Visit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class TrackVisits
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('GET')
            && ! $request->is('admin*', 'login', 'logout', 'sitemap.xml', 'robots.txt', 'feed', 'up')
            && ! $request->ajax()
            && $request->route()) {
            try {
                Visit::track($request->ip());
            } catch (\Throwable $e) {
                Log::warning('Visit tracking failed', [
                    'message' => $e->getMessage(),
                    'url' => $request->fullUrl(),
                ]);
            }
        }

        return $next($request);
    }
}
