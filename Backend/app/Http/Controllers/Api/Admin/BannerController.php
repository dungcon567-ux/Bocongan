<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Resources\BannerResource;
use App\Models\Banner;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class BannerController extends AdminCrudController
{
    protected string $model = Banner::class;

    protected string $resource = BannerResource::class;

    protected array $searchable = ['title'];

    protected array $booleans = ['is_active'];

    protected string $orderColumn = 'sort_order';

    protected string $orderDir = 'asc';

    protected function rules(Request $request, ?Model $model): array
    {
        return [
            'title'       => 'required|string|max:255',
            'subtitle'    => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image'       => 'nullable|string|max:500',
            'cta_text'    => 'nullable|string|max:80',
            'cta_url'     => 'nullable|string|max:500',
            'sort_order'  => 'nullable|integer',
            'is_active'   => 'sometimes|boolean',
        ];
    }
}
