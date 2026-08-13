<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Department;
use App\Models\Hotline;
use App\Models\Leader;
use App\Models\Post;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::allAsMap();

        $banners = Banner::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $featuredPosts = Post::with('category')
            ->where('is_featured', true)
            ->orderByDesc('published_at')
            ->take(5)
            ->get();

        $hotPosts = Post::with('category')
            ->where('is_hot', true)
            ->orderByDesc('published_at')
            ->take(4)
            ->get();

        $latestPosts = Post::with('category')
            ->orderByDesc('published_at')
            ->take(8)
            ->get();

        $categoriesWithPosts = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->take(4)
            ->get()
            ->map(function (Category $category) {
                $category->setRelation(
                    'recentPosts',
                    $category->posts()->orderByDesc('published_at')->take(4)->get()
                );

                return $category;
            });

        $services = Service::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $hotlines = Hotline::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $minister = Leader::where('is_active', true)
            ->orderBy('sort_order')
            ->first();

        $deputyMinisters = Leader::where('is_active', true)
            ->where('id', '!=', $minister?->id)
            ->orderBy('sort_order')
            ->get();

        $departments = Department::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $stats = [
            'posts' => Post::count(),
            'leaders' => Leader::count(),
            'departments' => Department::count(),
            'services' => Service::count(),
        ];

        $statCards = [
            ['icon' => 'newspaper',       'label' => 'Bài viết',       'val' => $stats['posts'],       'color' => '#ff3050'],
            ['icon' => 'user-tie',        'label' => 'Lãnh đạo Bộ',    'val' => $stats['leaders'],     'color' => '#ffcc00'],
            ['icon' => 'building-shield', 'label' => 'Cục/Vụ',         'val' => $stats['departments'], 'color' => '#5eead4'],
            ['icon' => 'bolt',            'label' => 'Dịch vụ công',    'val' => $stats['services'],    'color' => '#a78bfa'],
        ];

        return view('home', compact(
            'settings',
            'banners',
            'featuredPosts',
            'hotPosts',
            'latestPosts',
            'categoriesWithPosts',
            'services',
            'hotlines',
            'minister',
            'deputyMinisters',
            'departments',
            'stats',
            'statCards'
        ));
    }
}
