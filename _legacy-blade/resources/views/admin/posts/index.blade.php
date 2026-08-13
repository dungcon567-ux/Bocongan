@extends('layouts.admin')

@section('title', 'Bài viết')
@section('breadcrumb', 'Nội dung')
@section('page_title', 'Quản lý bài viết')

@section('content')

<div class="card overflow-hidden">
    {{-- Toolbar --}}
    <div class="p-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
        <form action="{{ route('admin.posts.index') }}" method="GET" class="flex flex-wrap items-center gap-2 flex-1 min-w-0">
            <div class="relative flex-1 min-w-[200px] max-w-md">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                <input type="text" name="s" value="{{ request('s') }}" placeholder="Tìm theo tiêu đề..."
                       class="form-input pl-9">
            </div>
            <select name="category" class="form-select w-auto">
                <option value="">Tất cả chuyên mục</option>
                @foreach($categories as $c)
                <option value="{{ $c->id }}" {{ request('category') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
            <select name="featured" class="form-select w-auto">
                <option value="">Tất cả</option>
                <option value="1" {{ request('featured') === '1' ? 'selected' : '' }}>Nổi bật</option>
                <option value="0" {{ request('featured') === '0' ? 'selected' : '' }}>Bình thường</option>
            </select>
            <button class="btn btn-secondary"><i class="fa-solid fa-filter"></i> Lọc</button>
            @if(request()->hasAny(['s','category','featured']))
            <a href="{{ route('admin.posts.index') }}" class="btn btn-ghost text-xs">Xoá lọc</a>
            @endif
        </form>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Bài viết mới</a>
    </div>

    {{-- Table --}}
    <div class="table-wrap">
        <table class="table table-cards">
            <thead>
                <tr>
                    <th class="w-16">Ảnh</th>
                    <th>Tiêu đề</th>
                    <th class="hidden lg:table-cell">Chuyên mục</th>
                    <th class="text-center hidden md:table-cell">Trạng thái</th>
                    <th class="text-right hidden md:table-cell">Lượt xem</th>
                    <th class="text-right whitespace-nowrap">Ngày đăng</th>
                    <th class="text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($posts as $p)
                <tr>
                    <td data-label="Ảnh">
                        @if($p->thumbnail)
                            <img src="{{ $p->thumbnail }}" alt="" class="w-12 h-12 object-cover rounded border border-slate-200">
                        @else
                            <div class="w-12 h-12 rounded bg-slate-100 grid place-items-center text-slate-400 text-xs">
                                <i class="fa-regular fa-image"></i>
                            </div>
                        @endif
                    </td>
                    <td class="cell-full" data-label="Tiêu đề">
                        <a href="{{ route('admin.posts.edit', $p) }}" class="font-semibold text-slate-900 hover:text-brand-red line-clamp-2">{{ $p->title }}</a>
                        <div class="text-xs text-slate-500 mt-1 font-mono">{{ Str::limit($p->slug ?? '', 50) }}</div>
                    </td>
                    <td class="hidden lg:table-cell" data-label="Chuyên mục">
                        @if($p->category)
                        <span class="badge" style="background: {{ $p->category->color ?? '#a8071a' }}15; color: {{ $p->category->color ?? '#a8071a' }}">
                            <i class="fa-solid fa-{{ $p->category->icon ?? 'newspaper' }} text-[9px]"></i>
                            {{ $p->category->name }}
                        </span>
                        @else
                        <span class="badge badge-gray">— Không có —</span>
                        @endif
                    </td>
                    <td class="text-center hidden md:table-cell" data-label="Trạng thái">
                        <div class="flex flex-wrap justify-center gap-1">
                            @if($p->is_featured)<span class="badge badge-yellow"><i class="fa-solid fa-star text-[8px]"></i> Nổi bật</span>@endif
                            @if($p->is_hot)<span class="badge badge-red"><i class="fa-solid fa-fire text-[8px]"></i> Hot</span>@endif
                            @if(!$p->is_featured && !$p->is_hot)<span class="badge badge-gray">—</span>@endif
                        </div>
                    </td>
                    <td class="text-right text-slate-600 font-mono text-sm hidden md:table-cell" data-label="Lượt xem">{{ number_format($p->views) }}</td>
                    <td class="text-right text-xs text-slate-500 whitespace-nowrap" data-label="Ngày đăng">{{ $p->published_at?->format('d/m/Y H:i') ?? '—' }}</td>
                    <td class="text-right" data-label="Thao tác">
                        <div class="inline-flex items-center gap-1">
                            <a href="{{ route('posts.show', $p->slug) }}" target="_blank" class="btn btn-ghost px-2 py-1.5" title="Xem">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.posts.edit', $p) }}" class="btn btn-secondary px-2 py-1.5" title="Sửa">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.posts.destroy', $p) }}"
                                  onsubmit="return confirm('Xoá bài viết \'{{ addslashes($p->title) }}\'?')" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger px-2 py-1.5" title="Xoá">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-12 text-slate-500">
                        <i class="fa-solid fa-folder-open text-4xl text-slate-300 mb-3"></i>
                        <p>Chưa có bài viết nào.</p>
                        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary mt-4 inline-flex">
                            <i class="fa-solid fa-plus"></i> Tạo bài đầu tiên
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($posts->hasPages())
    <div class="p-4 border-t border-slate-100">
        {{ $posts->onEachSide(1)->links() }}
    </div>
    @endif
</div>

@endsection
