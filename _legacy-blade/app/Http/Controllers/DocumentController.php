<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class DocumentController extends Controller
{
    public function index(Request $request): View
    {
        $q = Document::query();

        if ($s = $request->input('s')) {
            $q->where(fn ($w) => $w->where('title', 'like', "%{$s}%")->orWhere('number', 'like', "%{$s}%"));
        }
        if ($t = $request->input('type')) $q->where('type', $t);
        if ($st = $request->input('status')) $q->where('status', $st);
        if ($y = $request->input('year')) $q->whereYear('issued_date', $y);

        $documents = $q->orderByDesc('issued_date')->paginate(15)->withQueryString();

        // Don't cache Eloquent Collection (model class can change -> __PHP_Incomplete_Class on unserialize)
        $featured = Document::where('is_featured', true)
            ->orderByDesc('issued_date')
            ->take(4)
            ->get();

        $years = Cache::remember('documents_years_v2', 3600,
            fn () => Document::selectRaw('YEAR(issued_date) as y')->distinct()->orderByDesc('y')->pluck('y')->filter()->values()->toArray());

        return view('documents.index', compact('documents', 'featured', 'years'));
    }

    public function show(Document $document): View
    {
        $document->increment('downloads');
        $related = Document::where('type', $document->type)
            ->where('id', '!=', $document->id)
            ->orderByDesc('issued_date')
            ->take(5)
            ->get();
        return view('documents.show', compact('document', 'related'));
    }
}
