<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Post;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __invoke(Request $request): View
    {
        $q = trim((string) $request->input('q', ''));

        $posts = collect();
        $services = collect();
        $departments = collect();

        if ($q !== '') {
            $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $q) . '%';

            $posts = Post::with('category')
                ->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('excerpt', 'like', $like))
                ->orderByDesc('published_at')
                ->paginate(8)
                ->withQueryString();

            $services = Service::where(fn ($w) => $w->where('name', 'like', $like)->orWhere('description', 'like', $like))
                ->take(8)->get();

            $departments = Department::where(fn ($w) => $w->where('name', 'like', $like)->orWhere('short_name', 'like', $like))
                ->take(12)->get();
        }

        return view('search', compact('q', 'posts', 'services', 'departments'));
    }
}
