<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Resources\PostDetailResource;
use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends AdminCrudController
{
    protected string $model = Post::class;

    protected string $resource = PostDetailResource::class;

    protected int $perPage = 15;

    protected array $searchable = ['title'];

    protected array $booleans = ['is_featured', 'is_hot'];

    protected array $with = ['category'];

    protected function rules(Request $request, ?Model $model): array
    {
        return [
            'category_id'  => 'required|exists:categories,id',
            'title'        => 'required|string|max:255',
            'slug'         => 'nullable|string|max:255',
            'thumbnail'    => 'nullable|string|max:500',
            'excerpt'      => 'nullable|string|max:1000',
            'content'      => 'required|string',
            'author'       => 'nullable|string|max:120',
            'is_featured'  => 'sometimes|boolean',
            'is_hot'       => 'sometimes|boolean',
            'published_at' => 'nullable|date',
        ];
    }

    protected function applyFilters(Builder $query, Request $request): void
    {
        if ($categoryId = $request->input('category')) {
            $query->where('category_id', $categoryId);
        }
        if ($request->filled('featured')) {
            $query->where('is_featured', $request->boolean('featured'));
        }
    }

    protected function prepare(array $data, Request $request, ?Model $model): array
    {
        // `slug` là nullable nên có thể vắng mặt hoàn toàn trong dữ liệu đã validate.
        $slug = ($data['slug'] ?? null) ?: Str::slug($data['title']);

        if (! $model || $slug !== $model->slug) {
            $slug = $this->uniqueSlug($slug, $model?->id);
        }

        $data['slug'] = $slug;

        return $data;
    }

    private function uniqueSlug(string $slug, ?int $ignoreId = null): string
    {
        $original = $slug;
        $i = 1;

        while (Post::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $original . '-' . (++$i);
        }

        return $slug;
    }
}
