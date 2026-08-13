<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function show(string $slug): View
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $posts = $category->posts()
            ->with('category')
            ->orderByDesc('published_at')
            ->paginate(9)
            ->withQueryString();

        $otherCategories = Category::where('is_active', true)
            ->where('id', '!=', $category->id)
            ->orderBy('sort_order')
            ->withCount('posts')
            ->get();

        return view('categories.show', compact('category', 'posts', 'otherCategories'));
    }
}
