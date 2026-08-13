<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DocumentResource;
use App\Models\Document;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class DocumentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $q = Document::query();

        if ($s = $request->input('s')) {
            $q->where(fn ($w) => $w->where('title', 'like', "%{$s}%")->orWhere('number', 'like', "%{$s}%"));
        }
        if ($t = $request->input('type')) {
            $q->where('type', $t);
        }
        if ($st = $request->input('status')) {
            $q->where('status', $st);
        }
        if ($y = $request->input('year')) {
            $q->whereYear('issued_date', $y);
        }

        $documents = $q->orderByDesc('issued_date')
            ->paginate(min((int) $request->input('per_page', 15), 50));

        $featured = Document::where('is_featured', true)
            ->orderByDesc('issued_date')
            ->take(4)
            ->get();

        $years = Cache::remember('documents_years_v2', 3600, fn () => Document::query()
            ->selectRaw('YEAR(issued_date) as y')
            ->distinct()
            ->orderByDesc('y')
            ->pluck('y')
            ->filter()
            ->values()
            ->toArray());

        return response()->json([
            'documents' => DocumentResource::collection($documents)->response()->getData(true),
            'featured'  => DocumentResource::collection($featured),
            'years'     => $years,
            'types'     => Document::TYPES,
            'statuses'  => Document::STATUSES,
        ]);
    }

    public function show(Request $request, Document $document): JsonResponse
    {
        if ($request->boolean('track')) {
            $document->increment('downloads');
        }

        $related = Document::where('type', $document->type)
            ->where('id', '!=', $document->id)
            ->orderByDesc('issued_date')
            ->take(5)
            ->get();

        return response()->json([
            'document' => new DocumentResource($document),
            'related'  => DocumentResource::collection($related),
        ]);
    }
}
