@extends('layouts.admin')
@section('title', $service->exists ? 'Sửa dịch vụ' : 'Dịch vụ mới')
@section('breadcrumb', 'Dịch vụ · Dịch vụ công')
@section('page_title', $service->exists ? 'Sửa dịch vụ' : 'Thêm dịch vụ công')

@section('content')
<form action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" method="POST" class="max-w-3xl">
    @csrf @if($service->exists) @method('PUT') @endif

    <div class="card card-padded space-y-4">
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="form-label">Tên dịch vụ <span class="text-rose-500">*</span></label>
                <input name="name" value="{{ old('name', $service->name) }}" required maxlength="255" class="form-input">
            </div>
            <div>
                <label class="form-label">Slug</label>
                <input name="slug" value="{{ old('slug', $service->slug) }}" maxlength="255" class="form-input font-mono text-sm">
            </div>
        </div>
        <div class="grid md:grid-cols-3 gap-4">
            <div>
                <label class="form-label">Icon</label>
                <input name="icon" value="{{ old('icon', $service->icon ?? 'bolt') }}" maxlength="80" class="form-input">
            </div>
            <div>
                <label class="form-label">Màu</label>
                <div class="flex gap-2">
                    <input type="color" name="color" value="{{ old('color', $service->color ?? '#a8071a') }}" class="h-10 w-12 border border-slate-300 rounded cursor-pointer">
                    <input type="text" value="{{ old('color', $service->color ?? '#a8071a') }}" class="form-input font-mono text-sm" oninput="this.previousElementSibling.value=this.value">
                </div>
            </div>
            <div>
                <label class="form-label">Thứ tự</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order) }}" class="form-input">
            </div>
        </div>
        <div>
            <label class="form-label">URL liên kết</label>
            <input name="url" value="{{ old('url', $service->url) }}" maxlength="500" class="form-input" placeholder="https://dichvucong.bocongan.gov.vn">
        </div>
        <div>
            <label class="form-label">Mô tả</label>
            <textarea name="description" rows="3" maxlength="1000" class="form-textarea">{{ old('description', $service->description) }}</textarea>
        </div>

        <label class="flex items-center justify-between gap-3 pt-3 border-t border-slate-100">
            <span class="text-sm font-semibold text-slate-700">Đang hoạt động</span>
            <span class="toggle">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $service->id ? $service->is_active : true) ? 'checked' : '' }}>
                <span class="toggle-slider"></span>
            </span>
        </label>
    </div>

    <div class="mt-5 flex gap-2">
        <button class="btn btn-primary"><i class="fa-solid fa-save"></i> {{ $service->exists ? 'Cập nhật' : 'Tạo mới' }}</button>
        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Huỷ</a>
    </div>
</form>
@endsection
