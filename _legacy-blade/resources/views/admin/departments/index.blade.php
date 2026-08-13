@extends('layouts.admin')
@section('title', 'Đơn vị')
@section('breadcrumb', 'Tổ chức')
@section('page_title', 'Đơn vị trực thuộc')

@section('content')
<div class="card overflow-hidden">
    <div class="p-4 border-b border-slate-100 flex items-center justify-between">
        <p class="text-sm text-slate-600">Tổng <strong>{{ $departments->total() }}</strong> đơn vị</p>
        <a href="{{ route('admin.departments.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm đơn vị</a>
    </div>
    <table class="table table-cards">
        <thead>
            <tr>
                <th class="w-12">#</th>
                <th class="w-12"></th>
                <th>Tên đơn vị</th>
                <th class="hidden md:table-cell">Mã</th>
                <th class="text-center">Trạng thái</th>
                <th class="text-right">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @forelse($departments as $d)
            <tr>
                <td class="text-slate-400 font-mono">{{ $d->sort_order }}</td>
                <td><span class="w-8 h-8 rounded grid place-items-center bg-rose-50 text-brand-red"><i class="fa-solid fa-{{ $d->icon ?? 'building-shield' }}"></i></span></td>
                <td>
                    <div class="font-semibold text-slate-900">{{ $d->name }}</div>
                    @if($d->phone)<div class="text-xs text-slate-500">📞 {{ $d->phone }}</div>@endif
                </td>
                <td class="hidden md:table-cell">@if($d->short_name)<span class="badge badge-yellow font-mono">{{ $d->short_name }}</span>@endif</td>
                <td class="text-center">
                    @if($d->is_active)<span class="badge badge-green">Đang hoạt động</span>@else<span class="badge badge-gray">Tạm tắt</span>@endif
                </td>
                <td class="text-right">
                    <div class="inline-flex items-center gap-1">
                        <a href="{{ route('admin.departments.edit', $d) }}" class="btn btn-secondary px-2 py-1.5"><i class="fa-solid fa-pen-to-square"></i></a>
                        <form method="POST" action="{{ route('admin.departments.destroy', $d) }}" onsubmit="return confirm('Xoá đơn vị này?')" class="inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger px-2 py-1.5"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center py-12 text-slate-500">Chưa có đơn vị nào.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($departments->hasPages())<div class="p-4 border-t border-slate-100">{{ $departments->links() }}</div>@endif
</div>
@endsection
