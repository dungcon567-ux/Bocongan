@extends('layouts.admin')
@section('title', 'Tố giác tội phạm')
@section('breadcrumb', 'Tương tác công dân')
@section('page_title', 'Tin báo tố giác')

@section('content')
<div class="card overflow-hidden">
    <div class="p-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
        <form class="flex flex-wrap gap-2 flex-1 min-w-0">
            <div class="relative flex-1 min-w-[200px] max-w-md">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                <input name="s" value="{{ request('s') }}" placeholder="Tìm theo mã hoặc tiêu đề..." class="form-input pl-9">
            </div>
            <select name="status" class="form-select w-auto">
                <option value="">Tất cả trạng thái</option>
                @foreach(\App\Models\CrimeReport::STATUSES as $k => $v)<option value="{{ $k }}" {{ request('status') === $k ? 'selected' : '' }}>{{ $v['label'] }}</option>@endforeach
            </select>
            <button class="btn btn-secondary"><i class="fa-solid fa-filter"></i></button>
        </form>
        <div class="text-sm text-slate-600">{{ $reports->total() }} tin báo</div>
    </div>
    <div class="table-wrap">
    <table class="table table-cards">
        <thead>
            <tr>
                <th>Mã hồ sơ</th>
                <th>Loại</th>
                <th>Tiêu đề</th>
                <th class="hidden md:table-cell">Người báo</th>
                <th class="text-center">Trạng thái</th>
                <th class="text-right">Thời gian</th>
                <th class="text-right">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reports as $r)
            <tr>
                <td class="font-mono text-xs font-bold text-brand-red" data-label="Mã hồ sơ">{{ $r->case_no }}</td>
                <td data-label="Loại"><span class="badge badge-blue">{{ $r->category_label }}</span></td>
                <td class="cell-full" data-label="Tiêu đề"><a href="{{ route('admin.crime-reports.edit', $r) }}" class="font-semibold text-slate-900 hover:text-brand-red line-clamp-2">{{ $r->subject }}</a></td>
                <td class="hidden md:table-cell text-xs" data-label="Người báo">
                    @if($r->anonymous)<span class="badge badge-gray"><i class="fa-solid fa-user-secret text-[8px]"></i> Ẩn danh</span>
                    @else
                        <div class="font-semibold text-slate-700">{{ $r->reporter_name ?: '—' }}</div>
                        @if($r->reporter_phone)<div class="text-slate-500">{{ $r->reporter_phone }}</div>@endif
                    @endif
                </td>
                <td class="text-center" data-label="Trạng thái">
                    @php($s = \App\Models\CrimeReport::STATUSES[$r->status] ?? null)
                    <span class="badge badge-{{ $s['badge'] ?? 'gray' }}">{{ $s['label'] ?? '—' }}</span>
                </td>
                <td class="text-right text-xs text-slate-500 whitespace-nowrap" data-label="Thời gian">{{ $r->created_at->format('d/m/Y H:i') }}</td>
                <td class="text-right" data-label="Thao tác">
                    <div class="inline-flex gap-1">
                        <a href="{{ route('admin.crime-reports.edit', $r) }}" class="btn btn-secondary px-2 py-1.5"><i class="fa-solid fa-pen-to-square"></i></a>
                        <form method="POST" action="{{ route('admin.crime-reports.destroy', $r) }}" onsubmit="return confirm('Xoá hồ sơ?')" class="inline">@csrf @method('DELETE')<button class="btn btn-danger px-2 py-1.5"><i class="fa-solid fa-trash"></i></button></form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center py-12 text-slate-500">Chưa có tin báo nào.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
    @if($reports->hasPages())<div class="p-4 border-t border-slate-100">{{ $reports->links() }}</div>@endif
</div>
@endsection
