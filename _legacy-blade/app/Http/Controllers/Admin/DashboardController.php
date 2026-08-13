<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\CrimeReport;
use App\Models\Department;
use App\Models\Document;
use App\Models\Hotline;
use App\Models\Leader;
use App\Models\Post;
use App\Models\Service;
use App\Models\Subscriber;
use App\Models\Visit;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Cache totals 60s — gộp với sidebarCounts để đỡ trùng query
        $totals = Cache::remember('dashboard_totals', 60, function () {
            // Posts: 1 query gộp tất cả counts
            $postStats = Post::selectRaw('
                COUNT(*) as total,
                COUNT(CASE WHEN is_featured = 1 THEN 1 END) as featured,
                COUNT(CASE WHEN is_hot = 1 THEN 1 END) as hot,
                COALESCE(SUM(views), 0) as total_views
            ')->first();

            // Banner stats
            $bannerStats = Banner::selectRaw('
                COUNT(*) as total,
                COUNT(CASE WHEN is_active = 1 THEN 1 END) as active
            ')->first();

            // Category stats
            $catStats = Category::selectRaw('
                COUNT(*) as total,
                COUNT(CASE WHEN is_active = 1 THEN 1 END) as active
            ')->first();

            // Crime report stats
            $crStats = CrimeReport::selectRaw('
                COUNT(*) as total,
                COUNT(CASE WHEN status = "moi" THEN 1 END) as new_count
            ')->first();

            return [
                'posts'       => (int) $postStats->total,
                'categories'  => (int) $catStats->total,
                'leaders'     => Leader::count(),
                'departments' => Department::count(),
                'services'    => Service::count(),
                'hotlines'    => Hotline::count(),
                'banners'     => (int) $bannerStats->total,
                'views'       => (int) $postStats->total_views,
                'documents'   => Document::count(),
                'reports'     => (int) $crStats->total,
                'reports_new' => (int) $crStats->new_count,
                'subscribers' => Subscriber::count(),
                'visits'      => Visit::summary(),
                '_post_featured' => (int) $postStats->featured,
                '_post_hot'      => (int) $postStats->hot,
                '_banner_active' => (int) $bannerStats->active,
                '_cat_active'    => (int) $catStats->active,
            ];
        });

        $featured = [
            'posts'    => $totals['_post_featured'],
            'hot'      => $totals['_post_hot'],
            'active_b' => $totals['_banner_active'],
            'active_c' => $totals['_cat_active'],
        ];

        // 14 ngày gần nhất - bài viết theo ngày
        $days = collect(range(13, 0))->map(fn ($i) => Carbon::today()->subDays($i));
        $postsByDay = Cache::remember('dashboard_chart_14d_v2', 300, function () use ($days) {
            // ép về plain array để cache không lưu Eloquent Collection (tránh __PHP_Incomplete_Class sau khi model thay đổi)
            return Post::query()
                ->where('published_at', '>=', $days->first()->toDateString())
                ->selectRaw('DATE(published_at) as d, COUNT(*) as c')
                ->groupBy('d')
                ->pluck('c', 'd')
                ->toArray();
        });
        $chartData = $days->map(fn ($d) => [
            'label' => $d->translatedFormat('D, d/m'),
            'value' => (int) ($postsByDay[$d->toDateString()] ?? 0),
        ]);

        // Eloquent Collections KHÔNG được cache (tránh __PHP_Incomplete_Class khi model thay đổi)
        $topCategories = Category::withCount('posts')->orderByDesc('posts_count')->take(6)->get();
        $recentPosts   = Post::with('category')->orderByDesc('published_at')->take(8)->get();
        $popularPosts  = Post::with('category')->orderByDesc('views')->take(5)->get();

        return view('admin.dashboard', compact(
            'totals', 'featured', 'chartData', 'topCategories', 'recentPosts', 'popularPosts'
        ));
    }
}
