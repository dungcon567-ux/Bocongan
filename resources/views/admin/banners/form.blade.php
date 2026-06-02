@extends('layouts.admin')
@section('title', $banner->exists ? 'Sửa banner' : 'Banner mới')
@section('breadcrumb', 'Nội dung · Banner')
@section('page_title', $banner->exists ? 'Sửa banner' : 'Thêm banner')

@section('content')
<form action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="grid lg:grid-cols-3 gap-5">
    @csrf @if($banner->exists) @method('PUT') @endif

    <div class="lg:col-span-2 space-y-5">
        <div class="card card-padded space-y-4">
            <div>
                <label class="form-label">Tiêu đề <span class="text-rose-500">*</span></label>
                <input name="title" value="{{ old('title', $banner->title) }}" required maxlength="255" class="form-input">
            </div>
            <div>
                <label class="form-label">Phụ đề (eyebrow)</label>
                <input name="subtitle" value="{{ old('subtitle', $banner->subtitle) }}" maxlength="255" class="form-input" placeholder="VD: CÔNG AN NHÂN DÂN VIỆT NAM">
            </div>
            <div>
                <label class="form-label">Mô tả</label>
                <textarea name="description" rows="4" maxlength="1000" class="form-textarea">{{ old('description', $banner->description) }}</textarea>
            </div>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Text nút CTA</label>
                    <input name="cta_text" value="{{ old('cta_text', $banner->cta_text) }}" maxlength="80" class="form-input" placeholder="Tìm hiểu thêm">
                </div>
                <div>
                    <label class="form-label">URL nút CTA</label>
                    <input name="cta_url" value="{{ old('cta_url', $banner->cta_url) }}" maxlength="500" class="form-input">
                </div>
            </div>
        </div>
    </div>

    <aside class="space-y-5">
        <div class="card card-padded">
            <h3 class="font-bold text-slate-900 mb-3"><i class="fa-regular fa-image text-blue-500"></i> Ảnh banner</h3>
            @if($banner->image)
            <img src="{{ $banner->image }}" alt="" class="w-full aspect-video object-cover rounded border border-slate-200 mb-3">
            @endif
            <label class="form-label">Tải ảnh</label>
            <input type="file" name="image_file" accept="image/*" class="form-input">
            <label class="form-label mt-3">Hoặc URL ảnh</label>
            <input name="image" value="{{ old('image', $banner->image) }}" maxlength="500" class="form-input font-mono text-xs">
        </div>

        <div class="card card-padded">
            <label class="form-label">Thứ tự hiển thị</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $banner->sort_order) }}" class="form-input">

            <label class="flex items-center justify-between gap-3 mt-4 pt-4 border-t border-slate-100">
                <span class="text-sm font-semibold text-slate-700">Đang hoạt động</span>
                <span class="toggle">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $banner->id ? $banner->is_active : true) ? 'checked' : '' }}>
                    <span class="toggle-slider"></span>
                </span>
            </label>

            <div class="mt-5 pt-4 border-t border-slate-100 flex gap-2">
                <button class="btn btn-primary flex-1 justify-center"><i class="fa-solid fa-save"></i> {{ $banner->exists ? 'Cập nhật' : 'Tạo' }}</button>
                <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary">Huỷ</a>
            </div>
        </div>
    </aside>
</form>
@endsection
