@extends('layouts.admin')
@section('title', 'Dịch vụ công')
@section('breadcrumb', 'Dịch vụ')
@section('page_title', 'Dịch vụ công trực tuyến')

@section('content')
<div class="card overflow-hidden">
    <div class="p-4 border-b border-slate-100 flex items-center justify-between">
        <p class="text-sm text-slate-600">Tổng <strong>{{ $services->total() }}</strong> dịch vụ</p>
        <a href="{{ route('admin.services.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm dịch vụ</a>
    </div>
    <table class="table table-cards">
        <thead>
            <tr>
                <th class="w-12">#</th>
                <th class="w-12"></th>
                <th>Tên dịch vụ</th>
                <th class="hidden md:table-cell">URL</th>
                <th class="text-center">Trạng thái</th>
                <th class="text-right">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @forelse($services as $s)
            <tr>
                <td class="text-slate-400 font-mono">{{ $s->sort_order }}</td>
                <td>
                    <span class="w-8 h-8 rounded grid place-items-center" style="background: {{ $s->color ?? '#a8071a' }}15; color: {{ $s->color ?? '#a8071a' }}">
                        <i class="fa-solid fa-{{ $s->icon ?? 'bolt' }}"></i>
                    </span>
                </td>
                <td>
                    <div class="font-semibold text-slate-900">{{ $s->name }}</div>
                    @if($s->description)<div class="text-xs text-slate-500 line-clamp-1 mt-0.5">{{ $s->description }}</div>@endif
                </td>
                <td class="hidden md:table-cell">
                    @if($s->url)<a href="{{ $s->url }}" target="_blank" class="text-xs text-brand-red hover:underline font-mono">{{ Str::limit($s->url, 40) }}</a>@endif
                </td>
                <td class="text-center">
                    @if($s->is_active)<span class="badge badge-green">Đang dùng</span>@else<span class="badge badge-gray">Tắt</span>@endif
                </td>
                <td class="text-right">
                    <div class="inline-flex items-center gap-1">
                        <a href="{{ route('admin.services.edit', $s) }}" class="btn btn-secondary px-2 py-1.5"><i class="fa-solid fa-pen-to-square"></i></a>
                        <form method="POST" action="{{ route('admin.services.destroy', $s) }}" onsubmit="return confirm('Xoá dịch vụ này?')" class="inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger px-2 py-1.5"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center py-12 text-slate-500">Chưa có dịch vụ nào.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($services->hasPages())<div class="p-4 border-t border-slate-100">{{ $services->links() }}</div>@endif
</div>
@endsection
