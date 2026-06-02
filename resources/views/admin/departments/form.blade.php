@extends('layouts.admin')
@section('title', $department->exists ? 'Sửa đơn vị' : 'Đơn vị mới')
@section('breadcrumb', 'Tổ chức · Đơn vị')
@section('page_title', $department->exists ? 'Sửa đơn vị' : 'Thêm đơn vị')

@section('content')
<form action="{{ $department->exists ? route('admin.departments.update', $department) : route('admin.departments.store') }}" method="POST" class="max-w-3xl">
    @csrf @if($department->exists) @method('PUT') @endif

    <div class="card card-padded space-y-4">
        <div>
            <label class="form-label">Tên đầy đủ <span class="text-rose-500">*</span></label>
            <input name="name" value="{{ old('name', $department->name) }}" required maxlength="255" class="form-input">
        </div>
        <div class="grid md:grid-cols-3 gap-4">
            <div>
                <label class="form-label">Mã viết tắt</label>
                <input name="short_name" value="{{ old('short_name', $department->short_name) }}" maxlength="50" class="form-input font-mono" placeholder="A01, C02...">
            </div>
            <div>
                <label class="form-label">Icon</label>
                <input name="icon" value="{{ old('icon', $department->icon ?? 'building-shield') }}" maxlength="80" class="form-input" placeholder="building-shield">
            </div>
            <div>
                <label class="form-label">Thứ tự</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $department->sort_order) }}" class="form-input">
            </div>
        </div>
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="form-label">Website</label>
                <input name="website" value="{{ old('website', $department->website) }}" maxlength="255" class="form-input" placeholder="https://...">
            </div>
            <div>
                <label class="form-label">Điện thoại</label>
                <input name="phone" value="{{ old('phone', $department->phone) }}" maxlength="50" class="form-input">
            </div>
        </div>
        <div>
            <label class="form-label">Mô tả</label>
            <textarea name="description" rows="3" maxlength="1000" class="form-textarea">{{ old('description', $department->description) }}</textarea>
        </div>

        <label class="flex items-center justify-between gap-3 pt-3 border-t border-slate-100">
            <span class="text-sm font-semibold text-slate-700">Đang hoạt động</span>
            <span class="toggle">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $department->id ? $department->is_active : true) ? 'checked' : '' }}>
                <span class="toggle-slider"></span>
            </span>
        </label>
    </div>

    <div class="mt-5 flex gap-2">
        <button class="btn btn-primary"><i class="fa-solid fa-save"></i> {{ $department->exists ? 'Cập nhật' : 'Tạo mới' }}</button>
        <a href="{{ route('admin.departments.index') }}" class="btn btn-secondary">Huỷ</a>
    </div>
</form>
@endsection
