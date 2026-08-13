<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BannerResource;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\DepartmentResource;
use App\Http\Resources\HotlineResource;
use App\Http\Resources\LeaderResource;
use App\Http\Resources\PostResource;
use App\Http\Resources\ServiceResource;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Department;
use App\Models\Hotline;
use App\Models\Leader;
use App\Models\Post;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;

class HomeController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $banners = Banner::where('is_active', true)->orderBy('sort_order')->get();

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
                    $category->posts()->with('category')->orderByDesc('published_at')->take(4)->get()
                );

                return $category;
            });

        $services   = Service::where('is_active', true)->orderBy('sort_order')->get();
        $hotlines   = Hotline::where('is_active', true)->orderBy('sort_order')->get();
        $departments = Department::where('is_active', true)->orderBy('sort_order')->get();

        $minister = Leader::where('is_active', true)->orderBy('sort_order')->first();

        $deputyMinisters = Leader::where('is_active', true)
            ->where('id', '!=', $minister?->id)
            ->orderBy('sort_order')
            ->get();

        return response()->json([
            'settings'              => SiteSetting::allAsMap(),
            'banners'               => BannerResource::collection($banners),
            'featured_posts'        => PostResource::collection($featuredPosts),
            'hot_posts'             => PostResource::collection($hotPosts),
            'latest_posts'          => PostResource::collection($latestPosts),
            'categories_with_posts' => CategoryResource::collection($categoriesWithPosts),
            'services'              => ServiceResource::collection($services),
            'hotlines'              => HotlineResource::collection($hotlines),
            'departments'           => DepartmentResource::collection($departments),
            'minister'              => $minister ? new LeaderResource($minister) : null,
            'deputy_ministers'      => LeaderResource::collection($deputyMinisters),
            'stats'                 => [
                'posts'       => Post::count(),
                'leaders'     => Leader::count(),
                'departments' => Department::count(),
                'services'    => Service::count(),
            ],
        ]);
    }
}
