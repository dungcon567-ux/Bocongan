@extends('layouts.admin')

@section('title', $leader->exists ? 'Sửa lãnh đạo' : 'Lãnh đạo mới')
@section('breadcrumb', 'Tổ chức · Lãnh đạo')
@section('page_title', $leader->exists ? 'Sửa lãnh đạo' : 'Thêm lãnh đạo')

@section('content')
<form action="{{ $leader->exists ? route('admin.leaders.update', $leader) : route('admin.leaders.store') }}"
      method="POST" enctype="multipart/form-data" class="grid lg:grid-cols-3 gap-5">
    @csrf @if($leader->exists) @method('PUT') @endif

    <div class="lg:col-span-2 space-y-5">
        <div class="card card-padded space-y-4">
            <div>
                <label class="form-label">Họ và tên <span class="text-rose-500">*</span></label>
                <input name="full_name" value="{{ old('full_name', $leader->full_name) }}" required maxlength="200" class="form-input">
            </div>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Cấp hàm <span class="text-rose-500">*</span></label>
                    <select name="rank" required class="form-select">
                        @foreach(['Đại tướng','Thượng tướng','Trung tướng','Thiếu tướng','Đại tá'] as $r)
                        <option value="{{ $r }}" {{ old('rank', $leader->rank) === $r ? 'selected' : '' }}>{{ $r }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Chức vụ <span class="text-rose-500">*</span></label>
                    <input name="position" value="{{ old('position', $leader->position) }}" required maxlength="200" class="form-input" placeholder="Bộ trưởng / Thứ trưởng...">
                </div>
            </div>
            <div class="grid md:grid-cols-3 gap-4">
                <div>
                    <label class="form-label">Năm sinh</label>
                    <input type="number" name="year_of_birth" value="{{ old('year_of_birth', $leader->year_of_birth) }}" min="1900" max="2100" class="form-input">
                </div>
                <div>
                    <label class="form-label">Dân tộc</label>
                    <input name="ethnicity" value="{{ old('ethnicity', $leader->ethnicity ?? 'Kinh') }}" maxlength="50" class="form-input">
                </div>
                <div>
                    <label class="form-label">Thứ tự</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $leader->sort_order) }}" class="form-input">
                </div>
            </div>
            <div>
                <label class="form-label">Quê quán</label>
                <input name="hometown" value="{{ old('hometown', $leader->hometown) }}" maxlength="200" class="form-input">
            </div>
            <div>
                <label class="form-label">Chức vụ Đảng</label>
                <input name="party_position" value="{{ old('party_position', $leader->party_position) }}" maxlength="500" class="form-input">
            </div>
            <div>
                <label class="form-label">Tiểu sử</label>
                <textarea name="biography" rows="5" maxlength="3000" class="form-textarea">{{ old('biography', $leader->biography) }}</textarea>
            </div>
        </div>
    </div>

    <aside class="space-y-5">
        <div class="card card-padded">
            <h3 class="font-bold text-slate-900 mb-3"><i class="fa-regular fa-image text-blue-500"></i> Ảnh chân dung</h3>
            @if($leader->avatar)
            <img src="{{ $leader->avatar }}" alt="" class="w-full aspect-[3/4] object-cover object-top rounded border border-slate-200 mb-3">
            @endif
            <label class="form-label">Tải ảnh</label>
            <input type="file" name="avatar_file" accept="image/*" class="form-input">
            <label class="form-label mt-3">Hoặc URL ảnh</label>
            <input name="avatar" value="{{ old('avatar', $leader->avatar) }}" maxlength="500" class="form-input font-mono text-xs">
        </div>

        <div class="card card-padded">
            <label class="flex items-center justify-between gap-3">
                <span class="text-sm font-semibold text-slate-700">Đang nhiệm</span>
                <span class="toggle">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $leader->id ? $leader->is_active : true) ? 'checked' : '' }}>
                    <span class="toggle-slider"></span>
                </span>
            </label>

            <div class="mt-5 pt-4 border-t border-slate-100 flex gap-2">
                <button class="btn btn-primary flex-1 justify-center"><i class="fa-solid fa-save"></i> {{ $leader->exists ? 'Cập nhật' : 'Tạo' }}</button>
                <a href="{{ route('admin.leaders.index') }}" class="btn btn-secondary">Huỷ</a>
            </div>
        </div>
    </aside>
</form>
@endsection
