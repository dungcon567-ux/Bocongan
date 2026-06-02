@extends('layouts.admin')
@section('title', 'Banner')
@section('breadcrumb', 'Nội dung')
@section('page_title', 'Banner trang chủ')

@section('content')
<div class="card overflow-hidden">
    <div class="p-4 border-b border-slate-100 flex items-center justify-between">
        <p class="text-sm text-slate-600">Tổng <strong>{{ $banners->total() }}</strong> banner</p>
        <a href="{{ route('admin.banners.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm banner</a>
    </div>
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4 p-4">
        @forelse($banners as $b)
        <div class="border border-slate-200 rounded-lg overflow-hidden hover:shadow-md transition group">
            <div class="aspect-video bg-slate-100 relative overflow-hidden">
                @if($b->image)
                    <img src="{{ $b->image }}" alt="" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                @endif
                <div class="absolute top-2 left-2 flex gap-2">
                    <span class="badge {{ $b->is_active ? 'badge-green' : 'badge-gray' }}">{{ $b->is_active ? 'ON' : 'OFF' }}</span>
                    <span class="badge badge-blue font-mono">#{{ $b->sort_order }}</span>
                </div>
                @if($b->image)
                <div class="absolute bottom-2 left-2 right-2 text-white">
                    @if($b->subtitle)<div class="text-[10px] uppercase tracking-widest font-bold text-amber-200">{{ $b->subtitle }}</div>@endif
                    <div class="font-bold text-sm line-clamp-1 mt-0.5">{{ $b->title }}</div>
                </div>
                @endif
            </div>
            <div class="p-4">
                @if(!$b->image)
                    <div class="text-[10px] uppercase tracking-widest font-bold text-brand-red">{{ $b->subtitle }}</div>
                    <h3 class="font-bold text-slate-900 line-clamp-2 mt-1">{{ $b->title }}</h3>
                @endif
                @if($b->description)<p class="text-xs text-slate-500 line-clamp-2 mt-2">{{ $b->description }}</p>@endif
                <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                    <a href="{{ route('admin.banners.edit', $b) }}" class="btn btn-secondary px-3 py-1.5 text-xs flex-1 justify-center"><i class="fa-solid fa-pen-to-square"></i> Sửa</a>
                    <form method="POST" action="{{ route('admin.banners.destroy', $b) }}" onsubmit="return confirm('Xoá banner này?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger px-3 py-1.5 text-xs"><i class="fa-solid fa-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="md:col-span-2 lg:col-span-3 text-center py-12 text-slate-500">
            <i class="fa-regular fa-image text-4xl text-slate-300 mb-3"></i>
            <p>Chưa có banner nào.</p>
        </div>
        @endforelse
    </div>
    @if($banners->hasPages())<div class="p-4 border-t border-slate-100">{{ $banners->links() }}</div>@endif
</div>
@endsection
