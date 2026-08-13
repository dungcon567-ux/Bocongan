<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Khung CRUD dùng chung cho khu quản trị.
 *
 * Ảnh KHÔNG upload kèm trong các endpoint này: FE gọi POST /api/admin/uploads
 * trước để lấy URL, rồi gửi URL đó như một trường chuỗi bình thường.
 */
abstract class AdminCrudController extends Controller
{
    /** @var class-string<Model> */
    protected string $model;

    /** @var class-string */
    protected string $resource;

    protected int $perPage = 20;

    /** Cột được tìm kiếm qua tham số `s`. */
    protected array $searchable = [];

    /** Trường boolean cần ép kiểu trước khi ghi DB. */
    protected array $booleans = [];

    protected array $with = [];

    protected array $withCount = [];

    protected string $orderColumn = 'id';

    protected string $orderDir = 'desc';

    /** @param Model|null $model null khi tạo mới */
    abstract protected function rules(Request $request, ?Model $model): array;

    /** Điểm móc để sinh slug, gán mặc định… trước khi ghi. */
    protected function prepare(array $data, Request $request, ?Model $model): array
    {
        return $data;
    }

    /** Điểm móc cho filter riêng của từng module. */
    protected function applyFilters(Builder $query, Request $request): void
    {
        //
    }

    public function index(Request $request): JsonResponse
    {
        $query = $this->newQuery();

        if ($this->with) {
            $query->with($this->with);
        }
        if ($this->withCount) {
            $query->withCount($this->withCount);
        }

        if (($s = trim((string) $request->input('s', ''))) !== '' && $this->searchable) {
            $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $s) . '%';
            $query->where(function (Builder $w) use ($like) {
                foreach ($this->searchable as $column) {
                    $w->orWhere($column, 'like', $like);
                }
            });
        }

        $this->applyFilters($query, $request);

        $items = $query
            ->orderBy($this->orderColumn, $this->orderDir)
            ->paginate(min((int) $request->input('per_page', $this->perPage), 100));

        return response()->json(
            $this->resource::collection($items)->response()->getData(true)
        );
    }

    public function show(int|string $id): JsonResponse
    {
        $model = $this->newQuery()->with($this->with)->findOrFail($id);

        return response()->json(['data' => new $this->resource($model)]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->normalize($request->validate($this->rules($request, null)), $request);
        $data = $this->prepare($data, $request, null);

        $model = $this->newQuery()->create($data);

        return response()->json(['data' => new $this->resource($model)], 201);
    }

    public function update(Request $request, int|string $id): JsonResponse
    {
        $model = $this->newQuery()->findOrFail($id);

        $data = $this->normalize($request->validate($this->rules($request, $model)), $request);
        $data = $this->prepare($data, $request, $model);

        $model->update($data);

        return response()->json(['data' => new $this->resource($model->fresh($this->with))]);
    }

    public function destroy(int|string $id): JsonResponse
    {
        $this->newQuery()->findOrFail($id)->delete();

        return response()->json(['message' => 'Đã xoá.']);
    }

    protected function newQuery(): Builder
    {
        $model = $this->model;

        return $model::query();
    }

    /** Ép các trường boolean về true/false thay vì "1"/"on"/null. */
    private function normalize(array $data, Request $request): array
    {
        foreach ($this->booleans as $field) {
            $data[$field] = $request->boolean($field);
        }

        return $data;
    }
}
