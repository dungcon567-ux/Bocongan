<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\PostResource;
use App\Models\Banner;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\CrimeReport;
use App\Models\Department;
use App\Models\Document;
use App\Models\Hotline;
use App\Models\Leader;
use App\Models\Post;
use App\Models\Service;
use App\Models\Subscriber;
use App\Models\Visit;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $totals = Cache::remember('dashboard_totals', 60, function () {
            $postStats = Post::selectRaw('
                COUNT(*) as total,
                COUNT(CASE WHEN is_featured = 1 THEN 1 END) as featured,
                COUNT(CASE WHEN is_hot = 1 THEN 1 END) as hot,
                COALESCE(SUM(views), 0) as total_views
            ')->first();

            $bannerStats = Banner::selectRaw('
                COUNT(*) as total,
                COUNT(CASE WHEN is_active = 1 THEN 1 END) as active
            ')->first();

            $catStats = Category::selectRaw('
                COUNT(*) as total,
                COUNT(CASE WHEN is_active = 1 THEN 1 END) as active
            ')->first();

            $crStats = CrimeReport::selectRaw('
                COUNT(*) as total,
                COUNT(CASE WHEN status = "moi" THEN 1 END) as new_count
            ')->first();

            $contactStats = ContactMessage::selectRaw('
                COUNT(*) as total,
                COUNT(CASE WHEN status = "moi" THEN 1 END) as new_count
            ')->first();

            return [
                'posts'          => (int) $postStats->total,
                'categories'     => (int) $catStats->total,
                'leaders'        => Leader::count(),
                'departments'    => Department::count(),
                'services'       => Service::count(),
                'hotlines'       => Hotline::count(),
                'banners'        => (int) $bannerStats->total,
                'views'          => (int) $postStats->total_views,
                'documents'      => Document::count(),
                'reports'        => (int) $crStats->total,
                'reports_new'    => (int) $crStats->new_count,
                'contacts'       => (int) $contactStats->total,
                'contacts_new'   => (int) $contactStats->new_count,
                'subscribers'    => Subscriber::count(),
                'visits'         => Visit::summary(),
                'posts_featured' => (int) $postStats->featured,
                'posts_hot'      => (int) $postStats->hot,
                'banners_active' => (int) $bannerStats->active,
                'categories_active' => (int) $catStats->active,
            ];
        });

        // Biểu đồ 14 ngày gần nhất — số bài viết theo ngày
        $days = collect(range(13, 0))->map(fn ($i) => Carbon::today()->subDays($i));

        $postsByDay = Cache::remember('dashboard_chart_14d_v2', 300, fn () => Post::query()
            ->where('published_at', '>=', $days->first()->toDateString())
            ->selectRaw('DATE(published_at) as d, COUNT(*) as c')
            ->groupBy('d')
            ->pluck('c', 'd')
            ->toArray());

        $chartData = $days->map(fn ($d) => [
            'date'  => $d->toDateString(),
            'label' => $d->translatedFormat('D, d/m'),
            'value' => (int) ($postsByDay[$d->toDateString()] ?? 0),
        ]);

        return response()->json([
            'totals'         => $totals,
            'chart'          => $chartData,
            'top_categories' => CategoryResource::collection(
                Category::withCount('posts')->orderByDesc('posts_count')->take(6)->get()
            ),
            'recent_posts'   => PostResource::collection(
                Post::with('category')->orderByDesc('published_at')->take(8)->get()
            ),
            'popular_posts'  => PostResource::collection(
                Post::with('category')->orderByDesc('views')->take(5)->get()
            ),
        ]);
    }
}
