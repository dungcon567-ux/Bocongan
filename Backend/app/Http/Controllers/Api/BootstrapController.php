<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\HotlineResource;
use App\Models\Category;
use App\Models\Hotline;
use App\Models\SiteSetting;
use App\Models\Visit;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

/**
 * Dữ liệu dùng chung cho layout (header/footer) — thay cho ViewServiceProvider
 * composer của `layouts.app` ở bản Blade.
 */
class BootstrapController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'settings'   => Cache::remember('global_settings_v2', 3600, fn () => SiteSetting::allAsMap()),
            'visits'     => Cache::remember('visit_summary_v2', 3600, fn () => Visit::summary()),
            'categories' => CategoryResource::collection(
                Category::where('is_active', true)->orderBy('sort_order')->get()
            ),
            'hotlines'   => HotlineResource::collection(
                Hotline::where('is_active', true)->orderBy('sort_order')->take(2)->get()
            ),
        ]);
    }
}
