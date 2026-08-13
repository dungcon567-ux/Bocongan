<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\PostResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->withCount('posts')
            ->get();

        return response()->json(['data' => CategoryResource::collection($categories)]);
    }

    public function show(Request $request, string $slug): JsonResponse
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $posts = $category->posts()
            ->with('category')
            ->orderByDesc('published_at')
            ->paginate(min((int) $request->input('per_page', 9), 50));

        $otherCategories = Category::where('is_active', true)
            ->where('id', '!=', $category->id)
            ->orderBy('sort_order')
            ->withCount('posts')
            ->get();

        return response()->json([
            'category'         => new CategoryResource($category),
            'posts'            => PostResource::collection($posts)->response()->getData(true),
            'other_categories' => CategoryResource::collection($otherCategories),
        ]);
    }
}
