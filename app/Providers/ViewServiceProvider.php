<?php

namespace App\Providers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\CrimeReport;
use App\Models\Department;
use App\Models\Document;
use App\Models\Hotline;
use App\Models\Leader;
use App\Models\Post;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Subscriber;
use App\Models\Visit;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Public layouts — chỉ cache scalar/array, KHÔNG cache Eloquent Collection
        View::composer('layouts.app', function ($view) {
            $view->with([
                'globalSettings' => Cache::remember('global_settings_v2', 3600, fn () => SiteSetting::allAsMap()),
                'globalVisits'   => Cache::remember('visit_summary_v2', 3600, fn () => Visit::summary()),
                // Collections truy vấn trực tiếp — Laravel Eloquent Collection không cache an toàn khi model thay đổi
                'globalCategories' => Category::where('is_active', true)->orderBy('sort_order')->get(),
                'globalHotlines'   => Hotline::where('is_active', true)->orderBy('sort_order')->take(2)->get(),
            ]);
        });

        // Auth layout cũng cần globalSettings
        View::composer('auth.login', function ($view) {
            $view->with('globalSettings', Cache::remember('global_settings_v2', 3600, fn () => SiteSetting::allAsMap()));
        });

        // Admin layout: sidebar counts là array → cache OK
        View::composer('layouts.admin', function ($view) {
            $view->with('sidebarCounts', Cache::remember('sidebar_counts_v2', 60, fn () => [
                'posts'         => Post::count(),
                'categories'    => Category::count(),
                'banners'       => Banner::count(),
                'leaders'       => Leader::count(),
                'departments'   => Department::count(),
                'services'      => Service::count(),
                'hotlines'      => Hotline::count(),
                'documents'     => Document::count(),
                'crime_reports' => CrimeReport::count(),
                'crime_new'     => CrimeReport::where('status', 'moi')->count(),
                'subscribers'   => Subscriber::count(),
            ]));
        });
    }
}
