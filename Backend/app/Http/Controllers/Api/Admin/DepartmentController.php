<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Resources\DepartmentResource;
use App\Models\Department;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class DepartmentController extends AdminCrudController
{
    protected string $model = Department::class;

    protected string $resource = DepartmentResource::class;

    protected array $searchable = ['name', 'short_name'];

    protected array $booleans = ['is_active'];

    protected string $orderColumn = 'sort_order';

    protected string $orderDir = 'asc';

    protected function rules(Request $request, ?Model $model): array
    {
        return [
            'name'        => 'required|string|max:255',
            'short_name'  => 'nullable|string|max:50',
            'icon'        => 'nullable|string|max:80',
            'description' => 'nullable|string|max:1000',
            'website'     => 'nullable|string|max:255',
            'phone'       => 'nullable|string|max:50',
            'sort_order'  => 'nullable|integer',
            'is_active'   => 'sometimes|boolean',
        ];
    }
}
