<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocumentController extends Controller
{
    public function index(Request $request): View
    {
        $q = Document::query();
        if ($s = $request->input('s')) $q->where('title', 'like', "%{$s}%")->orWhere('number', 'like', "%{$s}%");
        if ($t = $request->input('type')) $q->where('type', $t);
        $documents = $q->orderByDesc('issued_date')->paginate(20)->withQueryString();
        return view('admin.documents.index', compact('documents'));
    }

    public function create(): View
    {
        return view('admin.documents.form', ['document' => new Document()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Document::create($this->validateData($request));
        return redirect()->route('admin.documents.index')->with('success', 'Đã thêm văn bản.');
    }

    public function edit(Document $document): View
    {
        return view('admin.documents.form', compact('document'));
    }

    public function update(Request $request, Document $document): RedirectResponse
    {
        $document->update($this->validateData($request));
        return redirect()->route('admin.documents.index')->with('success', 'Đã cập nhật.');
    }

    public function destroy(Document $document): RedirectResponse
    {
        $document->delete();
        return back()->with('success', 'Đã xoá.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'number'        => 'required|string|max:100',
            'type'          => 'required|string|max:80',
            'title'         => 'required|string|max:500',
            'summary'       => 'nullable|string|max:2000',
            'issuer'        => 'nullable|string|max:200',
            'issued_date'   => 'nullable|date',
            'effective_date'=> 'nullable|date',
            'status'        => 'required|in:hieu_luc,het_hieu_luc,du_thao',
            'field'         => 'nullable|string|max:200',
            'file_url'      => 'nullable|string|max:500',
            'is_featured'   => 'sometimes|boolean',
        ]) + ['is_featured' => $request->boolean('is_featured')];
    }
}
