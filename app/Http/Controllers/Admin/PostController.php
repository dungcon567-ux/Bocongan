<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    use HandlesImageUpload;

    public function index(Request $request): View
    {
        $q = Post::with('category')->orderByDesc('id');

        if ($s = $request->input('s')) {
            $q->where('title', 'like', "%{$s}%");
        }
        if ($cat = $request->input('category')) {
            $q->where('category_id', $cat);
        }
        if ($request->filled('featured')) {
            $q->where('is_featured', $request->boolean('featured'));
        }

        $posts = $q->paginate(15)->withQueryString();
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.posts.index', compact('posts', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('sort_order')->get();
        return view('admin.posts.form', ['post' => new Post(), 'categories' => $categories]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['slug'] = $this->uniqueSlug($data['slug']);
        $data['thumbnail'] = $this->uploadImage($request, 'thumbnail_file', 'posts') ?? $data['thumbnail'] ?? null;

        Post::create($data);

        return redirect()->route('admin.posts.index')->with('success', 'Đã tạo bài viết.');
    }

    public function edit(Post $post): View
    {
        $categories = Category::orderBy('sort_order')->get();
        return view('admin.posts.form', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $data = $this->validateData($request, $post->id);
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        if ($data['slug'] !== $post->slug) {
            $data['slug'] = $this->uniqueSlug($data['slug'], $post->id);
        }
        if ($file = $this->uploadImage($request, 'thumbnail_file', 'posts')) {
            $data['thumbnail'] = $file;
        }

        $post->update($data);

        return redirect()->route('admin.posts.index')->with('success', 'Đã cập nhật bài viết.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();
        return back()->with('success', 'Đã xoá bài viết.');
    }

    private function validateData(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title'       => 'required|string|max:255',
            'slug'        => 'nullable|string|max:255',
            'thumbnail'   => 'nullable|string|max:500',
            'excerpt'     => 'nullable|string|max:1000',
            'content'     => 'required|string',
            'author'      => 'nullable|string|max:120',
            'is_featured' => 'sometimes|boolean',
            'is_hot'      => 'sometimes|boolean',
            'published_at'=> 'nullable|date',
        ]) + [
            'is_featured' => $request->boolean('is_featured'),
            'is_hot'      => $request->boolean('is_hot'),
        ];
    }

    private function uniqueSlug(string $slug, ?int $ignoreId = null): string
    {
        $orig = $slug; $i = 1;
        while (Post::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $orig . '-' . (++$i);
        }
        return $slug;
    }

}
