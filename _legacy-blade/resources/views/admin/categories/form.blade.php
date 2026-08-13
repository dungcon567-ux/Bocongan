@extends('layouts.admin')

@section('title', $category->exists ? 'Sửa chuyên mục' : 'Chuyên mục mới')
@section('breadcrumb', 'Nội dung · Chuyên mục')
@section('page_title', $category->exists ? 'Sửa chuyên mục' : 'Chuyên mục mới')

@section('content')
<form action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
      method="POST" class="max-w-3xl">
    @csrf @if($category->exists) @method('PUT') @endif

    <div class="card card-padded space-y-4">
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="form-label">Tên chuyên mục <span class="text-rose-500">*</span></label>
                <input name="name" value="{{ old('name', $category->name) }}" required maxlength="200" class="form-input">
            </div>
            <div>
                <label class="form-label">Slug</label>
                <input name="slug" value="{{ old('slug', $category->slug) }}" maxlength="200" class="form-input font-mono text-sm" placeholder="tu-dong-tao">
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-4">
            <div>
                <label class="form-label">Icon (FontAwesome)</label>
                <div class="relative">
                    <i id="iconPreview" class="fa-solid fa-{{ old('icon', $category->icon ?: 'newspaper') }} absolute left-3 top-1/2 -translate-y-1/2 text-slate-500"></i>
                    <input name="icon" value="{{ old('icon', $category->icon) }}" maxlength="80" class="form-input pl-9" placeholder="newspaper" oninput="document.getElementById('iconPreview').className='fa-solid fa-'+this.value+' absolute left-3 top-1/2 -translate-y-1/2 text-slate-500'">
                </div>
                <p class="form-help">Tham khảo <a href="https://fontawesome.com/icons" target="_blank" class="text-brand-red">fontawesome.com</a></p>
            </div>
            <div>
                <label class="form-label">Màu (HEX)</label>
                <div class="flex gap-2">
                    <input type="color" name="color" value="{{ old('color', $category->color ?? '#a8071a') }}" class="h-10 w-12 border border-slate-300 rounded cursor-pointer">
                    <input type="text" value="{{ old('color', $category->color ?? '#a8071a') }}" class="form-input font-mono text-sm" oninput="this.previousElementSibling.value=this.value" onchange="document.getElementsByName('color')[0].value=this.value">
                </div>
            </div>
            <div>
                <label class="form-label">Thứ tự</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}" class="form-input">
            </div>
        </div>

        <div>
            <label class="form-label">Mô tả</label>
            <textarea name="description" rows="3" maxlength="1000" class="form-textarea">{{ old('description', $category->description) }}</textarea>
        </div>

        <label class="flex items-center justify-between gap-3 pt-3 border-t border-slate-100">
            <span class="text-sm font-semibold text-slate-700">Đang hoạt động</span>
            <span class="toggle">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->id ? $category->is_active : true) ? 'checked' : '' }}>
                <span class="toggle-slider"></span>
            </span>
        </label>
    </div>

    <div class="mt-5 flex gap-2">
        <button class="btn btn-primary"><i class="fa-solid fa-save"></i> {{ $category->exists ? 'Cập nhật' : 'Tạo mới' }}</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Huỷ</a>
    </div>
</form>
@endsection
