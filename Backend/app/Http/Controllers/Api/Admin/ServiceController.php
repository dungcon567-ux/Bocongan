<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Resources\ServiceResource;
use App\Models\Service;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends AdminCrudController
{
    protected string $model = Service::class;

    protected string $resource = ServiceResource::class;

    protected array $searchable = ['name'];

    protected array $booleans = ['is_active'];

    protected string $orderColumn = 'sort_order';

    protected string $orderDir = 'asc';

    protected function rules(Request $request, ?Model $model): array
    {
        return [
            'name'        => 'required|string|max:255',
            'slug'        => 'nullable|string|max:255',
            'icon'        => 'nullable|string|max:80',
            'color'       => 'nullable|string|max:20',
            'description' => 'nullable|string|max:1000',
            'url'         => 'nullable|string|max:500',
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
