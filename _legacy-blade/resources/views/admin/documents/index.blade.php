@extends('layouts.admin')
@section('title', 'Văn bản pháp luật')
@section('breadcrumb', 'Hệ thống pháp lý')
@section('page_title', 'Văn bản pháp luật')

@section('content')
<div class="card overflow-hidden">
    <div class="p-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
        <form class="flex flex-wrap gap-2 flex-1 min-w-0">
            <div class="relative flex-1 min-w-[200px] max-w-md">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                <input name="s" value="{{ request('s') }}" placeholder="Tìm số hiệu hoặc tiêu đề..." class="form-input pl-9">
            </div>
            <select name="type" class="form-select w-auto">
                <option value="">Tất cả loại</option>
                @foreach(\App\Models\Document::TYPES as $k => $v)<option value="{{ $k }}" {{ request('type') === $k ? 'selected' : '' }}>{{ $v }}</option>@endforeach
            </select>
            <button class="btn btn-secondary"><i class="fa-solid fa-filter"></i></button>
        </form>
        <a href="{{ route('admin.documents.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm văn bản</a>
    </div>
    <div class="table-wrap">
        <table class="table table-cards">
            <thead>
                <tr>
                    <th>Số hiệu</th>
                    <th>Loại</th>
                    <th>Tiêu đề</th>
                    <th class="hidden md:table-cell">Ngày BH</th>
                    <th class="text-center">Trạng thái</th>
                    <th class="text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($documents as $d)
                <tr>
                    <td class="font-mono text-xs font-bold text-brand-red" data-label="Số hiệu">{{ $d->number }}</td>
                    <td data-label="Loại"><span class="badge badge-blue">{{ $d->type_label }}</span></td>
                    <td class="cell-full" data-label="Tiêu đề"><a href="{{ route('admin.documents.edit', $d) }}" class="font-semibold text-slate-900 hover:text-brand-red line-clamp-2">{{ $d->title }}</a></td>
                    <td class="hidden md:table-cell text-xs text-slate-500" data-label="Ngày BH">{{ $d->issued_date?->format('d/m/Y') ?? '—' }}</td>
                    <td class="text-center" data-label="Trạng thái">
                        @php($s = \App\Models\Document::STATUSES[$d->status] ?? null)
                        <span class="badge badge-{{ $s['badge'] ?? 'gray' }}">{{ $s['label'] ?? '—' }}</span>
                    </td>
                    <td class="text-right" data-label="Thao tác">
                        <div class="inline-flex gap-1">
                            <a href="{{ route('documents.show', $d) }}" target="_blank" class="btn btn-ghost px-2 py-1.5"><i class="fa-solid fa-eye"></i></a>
                            <a href="{{ route('admin.documents.edit', $d) }}" class="btn btn-secondary px-2 py-1.5"><i class="fa-solid fa-pen-to-square"></i></a>
                            <form method="POST" action="{{ route('admin.documents.destroy', $d) }}" onsubmit="return confirm('Xoá văn bản?')" class="inline">@csrf @method('DELETE')<button class="btn btn-danger px-2 py-1.5"><i class="fa-solid fa-trash"></i></button></form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-12 text-slate-500">Chưa có văn bản nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($documents->hasPages())<div class="p-4 border-t border-slate-100">{{ $documents->links() }}</div>@endif
</div>
@endsection
