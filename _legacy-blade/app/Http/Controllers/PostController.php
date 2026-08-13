<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $posts = Post::with('category')
            ->orderByDesc('published_at')
            ->paginate(9)
            ->withQueryString();

        $featured = Post::with('category')
            ->where('is_featured', true)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->withCount('posts')
            ->get();

        return view('posts.index', compact('posts', 'featured', 'categories'));
    }

    public function show(string $slug): View
    {
        $post = Post::with('category')->where('slug', $slug)->firstOrFail();

        $post->increment('views');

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

        return view('posts.show', compact('post', 'related', 'latest'));
    }
}
