@extends('layouts.admin')

@section('title', $post->exists ? 'Sửa bài viết' : 'Bài viết mới')
@section('breadcrumb', 'Nội dung · Bài viết')
@section('page_title', $post->exists ? 'Sửa bài viết' : 'Bài viết mới')

@section('content')

<form action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
      method="POST" enctype="multipart/form-data" class="grid lg:grid-cols-3 gap-5">
    @csrf
    @if($post->exists) @method('PUT') @endif

    {{-- Main column --}}
    <div class="lg:col-span-2 space-y-5">
        {{-- Title + Slug --}}
        <div class="card card-padded">
            <label class="form-label">Tiêu đề <span class="text-rose-500">*</span></label>
            <input type="text" name="title" value="{{ old('title', $post->title) }}" required maxlength="255"
                   class="form-input text-lg font-semibold" placeholder="Nhập tiêu đề bài viết...">
            @error('title')<p class="form-error">{{ $message }}</p>@enderror

            <div class="mt-4">
                <label class="form-label">Slug (đường dẫn)</label>
                <div class="flex">
                    <span class="inline-flex items-center px-3 bg-slate-50 border border-r-0 border-slate-300 rounded-l-md text-sm text-slate-500 font-mono">/tin-tuc/</span>
                    <input type="text" name="slug" value="{{ old('slug', $post->slug) }}" maxlength="255"
                           class="form-input rounded-l-none font-mono text-sm" placeholder="tu-dong-tao-tu-tieu-de">
                </div>
                <p class="form-help">Để trống để hệ thống tự sinh từ tiêu đề.</p>
            </div>
        </div>

        {{-- Excerpt --}}
        <div class="card card-padded">
            <label class="form-label">Tóm tắt</label>
            <textarea name="excerpt" rows="3" maxlength="1000"
                      class="form-textarea" placeholder="Đoạn mô tả ngắn hiển thị trên danh sách...">{{ old('excerpt', $post->excerpt) }}</textarea>
            <p class="form-help">Hiển thị ở trang danh sách và meta description SEO.</p>
        </div>

        {{-- Content --}}
        <div class="card card-padded">
            <label class="form-label">Nội dung <span class="text-rose-500">*</span></label>
            <div class="text-xs text-slate-500 mb-2">Có thể dùng HTML cơ bản: <code class="bg-slate-100 px-1 rounded">&lt;p&gt;</code> <code class="bg-slate-100 px-1 rounded">&lt;h2&gt;</code> <code class="bg-slate-100 px-1 rounded">&lt;ul&gt;&lt;li&gt;</code> <code class="bg-slate-100 px-1 rounded">&lt;blockquote&gt;</code> <code class="bg-slate-100 px-1 rounded">&lt;a&gt;</code></div>
            <textarea name="content" rows="14" required class="form-textarea font-mono text-sm" style="line-height:1.6">{{ old('content', $post->content) }}</textarea>
            @error('content')<p class="form-error">{{ $message }}</p>@enderror
        </div>
    </div>

    {{-- Sidebar --}}
    <aside class="space-y-5">
        {{-- Publish actions --}}
        <div class="card card-padded">
            <h3 class="font-bold text-slate-900 mb-3"><i class="fa-solid fa-paper-plane text-brand-red"></i> Xuất bản</h3>

            <label class="form-label">Ngày đăng</label>
            <input type="datetime-local" name="published_at"
                   value="{{ old('published_at', optional($post->published_at)->format('Y-m-d\TH:i') ?: now()->format('Y-m-d\TH:i')) }}"
                   class="form-input">

            <label class="form-label mt-4">Tác giả</label>
            <input type="text" name="author" value="{{ old('author', $post->author ?? 'Cổng TTĐT Bộ Công an') }}"
                   maxlength="120" class="form-input">

            <div class="mt-4 pt-4 border-t border-slate-100 space-y-3">
                <label class="flex items-center justify-between gap-3">
                    <span class="text-sm font-semibold text-slate-700"><i class="fa-solid fa-star text-amber-500 mr-2"></i>Tin nổi bật</span>
                    <span class="toggle">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $post->is_featured) ? 'checked' : '' }}>
                        <span class="toggle-slider"></span>
                    </span>
                </label>
                <label class="flex items-center justify-between gap-3">
                    <span class="text-sm font-semibold text-slate-700"><i class="fa-solid fa-fire text-rose-500 mr-2"></i>Tin HOT</span>
                    <span class="toggle">
                        <input type="checkbox" name="is_hot" value="1" {{ old('is_hot', $post->is_hot) ? 'checked' : '' }}>
                        <span class="toggle-slider"></span>
                    </span>
                </label>
            </div>

            <div class="mt-5 pt-4 border-t border-slate-100 flex gap-2">
                <button type="submit" class="btn btn-primary flex-1 justify-center">
                    <i class="fa-solid fa-{{ $post->exists ? 'save' : 'plus' }}"></i>
                    {{ $post->exists ? 'Cập nhật' : 'Tạo mới' }}
                </button>
                <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">Huỷ</a>
            </div>
        </div>

        {{-- Category --}}
        <div class="card card-padded">
            <h3 class="font-bold text-slate-900 mb-3"><i class="fa-solid fa-layer-group text-violet-500"></i> Chuyên mục</h3>
            <select name="category_id" required class="form-select">
                <option value="">— Chọn chuyên mục —</option>
                @foreach($categories as $c)
                <option value="{{ $c->id }}" {{ old('category_id', $post->category_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
            @error('category_id')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        {{-- Thumbnail --}}
        <div class="card card-padded">
            <h3 class="font-bold text-slate-900 mb-3"><i class="fa-regular fa-image text-blue-500"></i> Ảnh đại diện</h3>

            @if($post->thumbnail)
            <img src="{{ $post->thumbnail }}" alt="" class="w-full aspect-video object-cover rounded border border-slate-200 mb-3">
            @endif

            <label class="form-label">Tải ảnh lên</label>
            <input type="file" name="thumbnail_file" accept="image/*" class="form-input">
            <p class="form-help">JPG, PNG. Hoặc nhập URL bên dưới.</p>

            <label class="form-label mt-3">URL ảnh</label>
            <input type="text" name="thumbnail" value="{{ old('thumbnail', $post->thumbnail) }}" maxlength="500"
                   class="form-input font-mono text-xs" placeholder="/images/posts/...">
        </div>
    </aside>
</form>

@endsection
