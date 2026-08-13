<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Resources\LeaderResource;
use App\Models\Leader;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class LeaderController extends AdminCrudController
{
    protected string $model = Leader::class;

    protected string $resource = LeaderResource::class;

    protected array $searchable = ['full_name', 'position'];

    protected array $booleans = ['is_active'];

    protected string $orderColumn = 'sort_order';

    protected string $orderDir = 'asc';

    protected function rules(Request $request, ?Model $model): array
    {
        return [
            'full_name'      => 'required|string|max:200',
            'rank'           => 'required|string|max:80',
            'position'       => 'required|string|max:200',
            'avatar'         => 'nullable|string|max:500',
            'year_of_birth'  => 'nullable|integer|min:1900|max:2100',
            'hometown'       => 'nullable|string|max:200',
            'ethnicity'      => 'nullable|string|max:50',
            'biography'      => 'nullable|string|max:3000',
            'party_position' => 'nullable|string|max:500',
            'sort_order'     => 'nullable|integer',
            'is_active'      => 'sometimes|boolean',
        ];
    }
}
