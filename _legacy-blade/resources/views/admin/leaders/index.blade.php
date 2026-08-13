@extends('layouts.admin')

@section('title', 'Lãnh đạo')
@section('breadcrumb', 'Tổ chức')
@section('page_title', 'Lãnh đạo Bộ')

@section('content')
<div class="card overflow-hidden">
    <div class="p-4 border-b border-slate-100 flex items-center justify-between">
        <p class="text-sm text-slate-600">Tổng <strong>{{ $leaders->total() }}</strong> lãnh đạo</p>
        <a href="{{ route('admin.leaders.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm lãnh đạo</a>
    </div>
    <table class="table table-cards">
        <thead>
            <tr>
                <th class="w-12">#</th>
                <th class="w-16">Ảnh</th>
                <th>Họ tên · Chức vụ</th>
                <th class="hidden md:table-cell">Cấp hàm</th>
                <th class="hidden lg:table-cell">Năm sinh · Quê quán</th>
                <th class="text-center">Trạng thái</th>
                <th class="text-right">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @forelse($leaders as $l)
            <tr>
                <td class="text-slate-400 font-mono">{{ $l->sort_order }}</td>
                <td>
                    @if($l->avatar)
                        <img src="{{ $l->avatar }}" alt="" class="w-10 h-10 rounded-full object-cover border border-slate-200">
                    @else
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-brand-red to-brand-redDark grid place-items-center text-amber-200">
                            <i class="fa-solid fa-user-shield text-sm"></i>
                        </div>
                    @endif
                </td>
                <td>
                    <div class="font-semibold text-slate-900">{{ $l->full_name }}</div>
                    <div class="text-xs text-slate-500 mt-0.5">{{ $l->position }}</div>
                </td>
                <td class="hidden md:table-cell"><span class="badge badge-red">{{ $l->rank }}</span></td>
                <td class="hidden lg:table-cell text-xs text-slate-600">
                    {{ $l->year_of_birth }}
                    @if($l->hometown)<div class="text-slate-500">{{ $l->hometown }}</div>@endif
                </td>
                <td class="text-center">
                    @if($l->is_active)<span class="badge badge-green">Đang nhiệm</span>
                    @else<span class="badge badge-gray">Ẩn</span>@endif
                </td>
                <td class="text-right">
                    <div class="inline-flex items-center gap-1">
                        <a href="{{ route('admin.leaders.edit', $l) }}" class="btn btn-secondary px-2 py-1.5"><i class="fa-solid fa-pen-to-square"></i></a>
                        <form method="POST" action="{{ route('admin.leaders.destroy', $l) }}" onsubmit="return confirm('Xoá lãnh đạo này?')" class="inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger px-2 py-1.5"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center py-12 text-slate-500">Chưa có dữ liệu.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($leaders->hasPages())<div class="p-4 border-t border-slate-100">{{ $leaders->links() }}</div>@endif
</div>
@endsection
