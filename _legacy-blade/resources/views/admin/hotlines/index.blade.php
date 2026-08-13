@extends('layouts.admin')
@section('title', 'Đường dây nóng')
@section('breadcrumb', 'Dịch vụ')
@section('page_title', 'Đường dây nóng')

@section('content')
<div class="card overflow-hidden">
    <div class="p-4 border-b border-slate-100 flex items-center justify-between">
        <p class="text-sm text-slate-600">Tổng <strong>{{ $hotlines->total() }}</strong> hotline</p>
        <a href="{{ route('admin.hotlines.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm hotline</a>
    </div>
    <table class="table table-cards">
        <thead>
            <tr>
                <th class="w-12">#</th>
                <th class="w-12"></th>
                <th>Tên</th>
                <th>Số điện thoại</th>
                <th class="text-center">Trạng thái</th>
                <th class="text-right">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @forelse($hotlines as $h)
            <tr>
                <td class="text-slate-400 font-mono">{{ $h->sort_order }}</td>
                <td><span class="w-8 h-8 rounded grid place-items-center" style="background: {{ $h->color ?? '#a8071a' }}15; color: {{ $h->color ?? '#a8071a' }}"><i class="fa-solid fa-{{ $h->icon ?? 'phone' }}"></i></span></td>
                <td>
                    <div class="font-semibold text-slate-900">{{ $h->name }}</div>
                    @if($h->description)<div class="text-xs text-slate-500 line-clamp-1 mt-0.5">{{ $h->description }}</div>@endif
                </td>
                <td><strong class="font-mono text-brand-red text-base">{{ $h->phone }}</strong></td>
                <td class="text-center">
                    @if($h->is_active)<span class="badge badge-green">Hoạt động</span>@else<span class="badge badge-gray">Tắt</span>@endif
                </td>
                <td class="text-right">
                    <div class="inline-flex items-center gap-1">
                        <a href="{{ route('admin.hotlines.edit', $h) }}" class="btn btn-secondary px-2 py-1.5"><i class="fa-solid fa-pen-to-square"></i></a>
                        <form method="POST" action="{{ route('admin.hotlines.destroy', $h) }}" onsubmit="return confirm('Xoá hotline này?')" class="inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger px-2 py-1.5"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center py-12 text-slate-500">Chưa có hotline nào.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($hotlines->hasPages())<div class="p-4 border-t border-slate-100">{{ $hotlines->links() }}</div>@endif
</div>
@endsection
