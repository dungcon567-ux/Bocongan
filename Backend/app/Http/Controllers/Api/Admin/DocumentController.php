<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Resources\DocumentResource;
use App\Models\Document;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class DocumentController extends AdminCrudController
{
    protected string $model = Document::class;

    protected string $resource = DocumentResource::class;

    protected array $searchable = ['title', 'number'];

    protected array $booleans = ['is_featured'];

    protected string $orderColumn = 'issued_date';

    protected function rules(Request $request, ?Model $model): array
    {
        return [
            'number'         => 'required|string|max:100',
            'type'           => 'required|string|max:80',
            'title'          => 'required|string|max:500',
            'summary'        => 'nullable|string|max:2000',
            'issuer'         => 'nullable|string|max:200',
            'issued_date'    => 'nullable|date',
            'effective_date' => 'nullable|date',
            'status'         => 'required|in:hieu_luc,het_hieu_luc,du_thao',
            'field'          => 'nullable|string|max:200',
            'file_url'       => 'nullable|string|max:500',
            'is_featured'    => 'sometimes|boolean',
        ];
    }

    protected function applyFilters(Builder $query, Request $request): void
    {
        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
    }
}
