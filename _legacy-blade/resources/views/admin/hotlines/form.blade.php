@extends('layouts.admin')
@section('title', $hotline->exists ? 'Sửa hotline' : 'Hotline mới')
@section('breadcrumb', 'Dịch vụ · Hotline')
@section('page_title', $hotline->exists ? 'Sửa hotline' : 'Thêm hotline')

@section('content')
<form action="{{ $hotline->exists ? route('admin.hotlines.update', $hotline) : route('admin.hotlines.store') }}" method="POST" class="max-w-3xl">
    @csrf @if($hotline->exists) @method('PUT') @endif

    <div class="card card-padded space-y-4">
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="form-label">Tên hotline <span class="text-rose-500">*</span></label>
                <input name="name" value="{{ old('name', $hotline->name) }}" required maxlength="200" class="form-input">
            </div>
            <div>
                <label class="form-label">Số điện thoại <span class="text-rose-500">*</span></label>
                <input name="phone" value="{{ old('phone', $hotline->phone) }}" required maxlength="50" class="form-input font-mono">
            </div>
        </div>
        <div class="grid md:grid-cols-3 gap-4">
            <div>
                <label class="form-label">Icon</label>
                <input name="icon" value="{{ old('icon', $hotline->icon ?? 'phone') }}" maxlength="80" class="form-input">
            </div>
            <div>
                <label class="form-label">Màu</label>
                <div class="flex gap-2">
                    <input type="color" name="color" value="{{ old('color', $hotline->color ?? '#a8071a') }}" class="h-10 w-12 border border-slate-300 rounded cursor-pointer">
                    <input type="text" value="{{ old('color', $hotline->color ?? '#a8071a') }}" class="form-input font-mono text-sm" oninput="this.previousElementSibling.value=this.value">
                </div>
            </div>
            <div>
                <label class="form-label">Thứ tự</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $hotline->sort_order) }}" class="form-input">
            </div>
        </div>
        <div>
            <label class="form-label">Mô tả</label>
            <textarea name="description" rows="3" maxlength="1000" class="form-textarea">{{ old('description', $hotline->description) }}</textarea>
        </div>

        <label class="flex items-center justify-between gap-3 pt-3 border-t border-slate-100">
            <span class="text-sm font-semibold text-slate-700">Đang hoạt động</span>
            <span class="toggle">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $hotline->id ? $hotline->is_active : true) ? 'checked' : '' }}>
                <span class="toggle-slider"></span>
            </span>
        </label>
    </div>

    <div class="mt-5 flex gap-2">
        <button class="btn btn-primary"><i class="fa-solid fa-save"></i> {{ $hotline->exists ? 'Cập nhật' : 'Tạo mới' }}</button>
        <a href="{{ route('admin.hotlines.index') }}" class="btn btn-secondary">Huỷ</a>
    </div>
</form>
@endsection
