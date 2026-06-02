@extends('layouts.admin')

@section('title', 'Chuyên mục')
@section('breadcrumb', 'Nội dung')
@section('page_title', 'Chuyên mục bài viết')

@section('content')
<div class="card overflow-hidden">
    <div class="p-4 border-b border-slate-100 flex items-center justify-between">
        <p class="text-sm text-slate-600">Tổng <strong>{{ $categories->total() }}</strong> chuyên mục</p>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm chuyên mục</a>
    </div>
    <table class="table table-cards">
        <thead>
            <tr>
                <th class="w-16">#</th>
                <th class="w-12"></th>
                <th>Tên</th>
                <th>Slug</th>
                <th class="text-center">Bài viết</th>
                <th class="text-center">Trạng thái</th>
                <th class="text-right">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $c)
            <tr>
                <td class="text-slate-400 font-mono" data-label="#">{{ $c->sort_order }}</td>
                <td data-label="Icon">
                    <span class="w-8 h-8 rounded grid place-items-center" style="background: {{ $c->color ?? '#a8071a' }}15; color: {{ $c->color ?? '#a8071a' }}">
                        <i class="fa-solid fa-{{ $c->icon ?? 'newspaper' }}"></i>
                    </span>
                </td>
                <td class="cell-full" data-label="Tên">
                    <div class="font-semibold text-slate-900">{{ $c->name }}</div>
                    @if($c->description)<div class="text-xs text-slate-500 line-clamp-1 mt-0.5">{{ $c->description }}</div>@endif
                </td>
                <td class="text-slate-500 font-mono text-xs" data-label="Slug">{{ $c->slug }}</td>
                <td class="text-center" data-label="Bài viết"><span class="badge badge-blue">{{ $c->posts_count }}</span></td>
                <td class="text-center" data-label="Trạng thái">
                    @if($c->is_active)<span class="badge badge-green"><i class="fa-solid fa-circle text-[6px]"></i> Đang dùng</span>
                    @else<span class="badge badge-gray">Tạm tắt</span>@endif
                </td>
                <td class="text-right" data-label="Thao tác">
                    <div class="inline-flex items-center gap-1">
                        <a href="{{ route('admin.categories.edit', $c) }}" class="btn btn-secondary px-2 py-1.5"><i class="fa-solid fa-pen-to-square"></i></a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" onsubmit="return confirm('Xoá chuyên mục này?')" class="inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger px-2 py-1.5"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center py-12 text-slate-500">Chưa có chuyên mục nào.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($categories->hasPages())
    <div class="p-4 border-t border-slate-100">{{ $categories->links() }}</div>
    @endif
</div>
@endsection
