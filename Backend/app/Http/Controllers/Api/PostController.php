<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\PostDetailResource;
use App\Http\Resources\PostResource;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $posts = Post::with('category')
            ->orderByDesc('published_at')
            ->paginate(min((int) $request->input('per_page', 9), 50));

        $featured = Post::with('category')
            ->where('is_featured', true)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->withCount('posts')
            ->get();

        return response()->json([
            'posts'      => PostResource::collection($posts)->response()->getData(true),
            'featured'   => PostResource::collection($featured),
            'categories' => CategoryResource::collection($categories),
        ]);
    }

    public function show(Request $request, string $slug): JsonResponse
    {
        $post = Post::with('category')->where('slug', $slug)->firstOrFail();

        // Chỉ đếm view khi FE báo đây là lượt xem thật của người dùng,
        // tránh cộng nhầm khi Next.js prefetch / build sitemap.
        if ($request->boolean('track')) {
            $post->increment('views');
        }

        $related = Post::with('category')
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->orderByDesc('published_at')
            ->take(4)
            ->get();

        $latest = Post::with('category')
            ->where('id', '!=', $post->id)
            ->orderByDesc('published_at')
            ->take(5)
            ->get();

        return response()->json([
            'post'    => new PostDetailResource($post),
            'related' => PostResource::collection($related),
            'latest'  => PostResource::collection($latest),
        ]);
    }
}
