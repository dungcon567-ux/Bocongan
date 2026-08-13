<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends AdminCrudController
{
    protected string $model = Category::class;

    protected string $resource = CategoryResource::class;

    protected array $searchable = ['name'];

    protected array $booleans = ['is_active'];

    protected array $withCount = ['posts'];

    protected string $orderColumn = 'sort_order';

    protected string $orderDir = 'asc';

    protected function rules(Request $request, ?Model $model): array
    {
        return [
            'name'        => 'required|string|max:200',
            'slug'        => 'nullable|string|max:200',
            'icon'        => 'nullable|string|max:80',
            'color'       => 'nullable|string|max:20',
            'description' => 'nullable|string|max:1000',
            'sort_order'  => 'nullable|integer',
            'is_active'   => 'sometimes|boolean',
        ];
    }

    protected function prepare(array $data, Request $request, ?Model $model): array
    {
        // `slug` là nullable nên có thể vắng mặt hoàn toàn trong dữ liệu đã validate.
        $data['slug'] = ($data['slug'] ?? null) ?: Str::slug($data['name']);

        return $data;
    }
}
