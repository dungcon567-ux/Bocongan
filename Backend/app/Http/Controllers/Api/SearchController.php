<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DepartmentResource;
use App\Http\Resources\PostResource;
use App\Http\Resources\ServiceResource;
use App\Models\Department;
use App\Models\Post;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q', ''));

        if ($q === '') {
            return response()->json([
                'q'           => '',
                'posts'       => null,
                'services'    => [],
                'departments' => [],
            ]);
        }

        $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $q) . '%';

        $posts = Post::with('category')
            ->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('excerpt', 'like', $like))
            ->orderByDesc('published_at')
            ->paginate(8);

        $services = Service::where(fn ($w) => $w->where('name', 'like', $like)->orWhere('description', 'like', $like))
            ->take(8)->get();

        $departments = Department::where(fn ($w) => $w->where('name', 'like', $like)->orWhere('short_name', 'like', $like))
            ->take(12)->get();

        return response()->json([
            'q'           => $q,
            'posts'       => PostResource::collection($posts)->response()->getData(true),
            'services'    => ServiceResource::collection($services),
            'departments' => DepartmentResource::collection($departments),
        ]);
    }
}
