<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DepartmentResource;
use App\Http\Resources\HotlineResource;
use App\Http\Resources\LeaderResource;
use App\Http\Resources\ServiceResource;
use App\Models\Department;
use App\Models\Hotline;
use App\Models\Leader;
use App\Models\Service;
use Illuminate\Http\JsonResponse;

/** Các danh mục tĩnh: dịch vụ công, đơn vị, đường dây nóng, lãnh đạo, trang giới thiệu. */
class DirectoryController extends Controller
{
    public function services(): JsonResponse
    {
        return response()->json([
            'data' => ServiceResource::collection(
                Service::where('is_active', true)->orderBy('sort_order')->get()
            ),
        ]);
    }

    public function departments(): JsonResponse
    {
        return response()->json([
            'data' => DepartmentResource::collection(
                Department::where('is_active', true)->orderBy('sort_order')->get()
            ),
        ]);
    }

    public function hotlines(): JsonResponse
    {
        return response()->json([
            'data' => HotlineResource::collection(
                Hotline::where('is_active', true)->orderBy('sort_order')->get()
            ),
        ]);
    }

    public function leaders(): JsonResponse
    {
        return response()->json([
            'data' => LeaderResource::collection(
                Leader::where('is_active', true)->orderBy('sort_order')->get()
            ),
        ]);
    }

    /** Trang "Giới thiệu": bộ trưởng + thứ trưởng + các đơn vị. */
    public function about(): JsonResponse
    {
        $minister = Leader::where('is_active', true)->orderBy('sort_order')->first();

        $deputyMinisters = Leader::where('is_active', true)
            ->where('id', '!=', $minister?->id)
            ->orderBy('sort_order')
            ->get();

        return response()->json([
            'minister'         => $minister ? new LeaderResource($minister) : null,
            'deputy_ministers' => LeaderResource::collection($deputyMinisters),
            'departments'      => DepartmentResource::collection(
                Department::where('is_active', true)->orderBy('sort_order')->get()
            ),
        ]);
    }
}
