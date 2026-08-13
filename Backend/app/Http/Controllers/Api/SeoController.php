<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\JsonResponse;

/** Dữ liệu thô để Next.js tự sinh sitemap.xml và RSS feed. */
class SeoController extends Controller
{
    public function sitemap(): JsonResponse
    {
        return response()->json([
            'categories' => Category::where('is_active', true)
                ->get(['slug', 'updated_at'])
                ->map(fn ($c) => [
                    'slug'    => $c->slug,
                    'lastmod' => $c->updated_at?->toIso8601String(),
                ]),
            'posts' => Post::orderByDesc('updated_at')
                ->take(2000)
                ->get(['slug', 'updated_at'])
                ->map(fn ($p) => [
                    'slug'    => $p->slug,
                    'lastmod' => $p->updated_at?->toIso8601String(),
                ]),
        ]);
    }

    public function feed(): JsonResponse
    {
        $posts = Post::with('category')
            ->orderByDesc('published_at')
            ->take(30)
            ->get();

        return response()->json([
            'data' => $posts->map(fn (Post $p) => [
                'title'        => $p->title,
                'slug'         => $p->slug,
                'excerpt'      => $p->excerpt,
                'category'     => $p->category?->name,
                'published_at' => $p->published_at?->toRfc2822String(),
            ]),
        ]);
    }
}
