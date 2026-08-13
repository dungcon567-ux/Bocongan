<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Resources\HotlineResource;
use App\Models\Hotline;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class HotlineController extends AdminCrudController
{
    protected string $model = Hotline::class;

    protected string $resource = HotlineResource::class;

    protected array $searchable = ['name', 'phone'];

    protected array $booleans = ['is_active'];

    protected string $orderColumn = 'sort_order';

    protected string $orderDir = 'asc';

    protected function rules(Request $request, ?Model $model): array
    {
        return [
            'name'        => 'required|string|max:200',
            'phone'       => 'required|string|max:50',
            'icon'        => 'nullable|string|max:80',
            'color'       => 'nullable|string|max:20',
            'description' => 'nullable|string|max:1000',
            'sort_order'  => 'nullable|integer',
            'is_active'   => 'sometimes|boolean',
        ];
    }
}
