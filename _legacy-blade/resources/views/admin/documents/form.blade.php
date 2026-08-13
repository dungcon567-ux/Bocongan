@extends('layouts.admin')
@section('title', $document->exists ? 'Sửa văn bản' : 'Văn bản mới')
@section('breadcrumb', 'Hệ thống pháp lý')
@section('page_title', $document->exists ? 'Sửa văn bản' : 'Thêm văn bản')

@section('content')
<form action="{{ $document->exists ? route('admin.documents.update', $document) : route('admin.documents.store') }}" method="POST" class="max-w-4xl">
    @csrf @if($document->exists) @method('PUT') @endif

    <div class="card card-padded space-y-4">
        <div class="grid md:grid-cols-3 gap-4">
            <div>
                <label class="form-label">Số hiệu <span class="text-rose-500">*</span></label>
                <input name="number" value="{{ old('number', $document->number) }}" required maxlength="100" class="form-input font-mono" placeholder="02/2025/NĐ-CP">
            </div>
            <div>
                <label class="form-label">Loại văn bản <span class="text-rose-500">*</span></label>
                <select name="type" required class="form-select">
                    @foreach(\App\Models\Document::TYPES as $k => $v)
                    <option value="{{ $k }}" {{ old('type', $document->type) === $k ? 'selected' : '' }}>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Trạng thái <span class="text-rose-500">*</span></label>
                <select name="status" required class="form-select">
                    @foreach(\App\Models\Document::STATUSES as $k => $v)
                    <option value="{{ $k }}" {{ old('status', $document->status ?: 'hieu_luc') === $k ? 'selected' : '' }}>{{ $v['label'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="form-label">Tiêu đề / Trích yếu <span class="text-rose-500">*</span></label>
            <input name="title" value="{{ old('title', $document->title) }}" required maxlength="500" class="form-input">
        </div>

        <div>
            <label class="form-label">Nội dung tóm tắt</label>
            <textarea name="summary" rows="4" maxlength="2000" class="form-textarea">{{ old('summary', $document->summary) }}</textarea>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="form-label">Cơ quan ban hành</label>
                <input name="issuer" value="{{ old('issuer', $document->issuer ?? 'Bộ Công an') }}" maxlength="200" class="form-input">
            </div>
            <div>
                <label class="form-label">Lĩnh vực</label>
                <input name="field" value="{{ old('field', $document->field) }}" maxlength="200" class="form-input">
            </div>
            <div>
                <label class="form-label">Ngày ban hành</label>
                <input type="date" name="issued_date" value="{{ old('issued_date', $document->issued_date?->format('Y-m-d')) }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Ngày hiệu lực</label>
                <input type="date" name="effective_date" value="{{ old('effective_date', $document->effective_date?->format('Y-m-d')) }}" class="form-input">
            </div>
        </div>

        <div>
            <label class="form-label">Đường dẫn tệp PDF</label>
            <input name="file_url" value="{{ old('file_url', $document->file_url) }}" maxlength="500" class="form-input font-mono text-sm" placeholder="https://...">
        </div>

        <label class="flex items-center justify-between gap-3 pt-3 border-t border-slate-100">
            <span class="text-sm font-semibold text-slate-700"><i class="fa-solid fa-star text-amber-500 mr-2"></i>Văn bản nổi bật</span>
            <span class="toggle">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $document->is_featured) ? 'checked' : '' }}>
                <span class="toggle-slider"></span>
            </span>
        </label>
    </div>

    <div class="mt-5 flex gap-2">
        <button class="btn btn-primary"><i class="fa-solid fa-save"></i> {{ $document->exists ? 'Cập nhật' : 'Tạo mới' }}</button>
        <a href="{{ route('admin.documents.index') }}" class="btn btn-secondary">Huỷ</a>
    </div>
</form>
@endsection
