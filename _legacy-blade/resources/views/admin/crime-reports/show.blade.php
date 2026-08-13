@extends('layouts.admin')
@section('title', 'Hồ sơ ' . $report->case_no)
@section('breadcrumb', 'Tương tác công dân · Tố giác')
@section('page_title', 'Hồ sơ ' . $report->case_no)

@section('content')
<div class="grid lg:grid-cols-3 gap-5">
    <div class="lg:col-span-2 space-y-5">
        <div class="card card-padded">
            <div class="flex items-center gap-2 mb-3">
                <span class="badge badge-blue">{{ $report->category_label }}</span>
                @php($s = \App\Models\CrimeReport::STATUSES[$report->status] ?? null)
                <span class="badge badge-{{ $s['badge'] ?? 'gray' }}">{{ $s['label'] ?? '—' }}</span>
                @if($report->anonymous)<span class="badge badge-gray"><i class="fa-solid fa-user-secret text-[8px]"></i> Ẩn danh</span>@endif
            </div>
            <div class="font-mono text-brand-red font-bold text-sm mb-2">{{ $report->case_no }}</div>
            <h2 class="text-xl font-bold text-slate-900">{{ $report->subject }}</h2>

            <dl class="mt-5 grid sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
                @if($report->location)
                <div class="flex"><dt class="text-slate-500 uppercase text-xs tracking-widest font-bold w-32 shrink-0">Địa điểm</dt><dd class="text-slate-900 font-semibold">{{ $report->location }}</dd></div>
                @endif
                @if($report->happened_at)
                <div class="flex"><dt class="text-slate-500 uppercase text-xs tracking-widest font-bold w-32 shrink-0">Thời điểm</dt><dd class="text-slate-900 font-semibold">{{ $report->happened_at->format('d/m/Y H:i') }}</dd></div>
                @endif
                <div class="flex"><dt class="text-slate-500 uppercase text-xs tracking-widest font-bold w-32 shrink-0">Tiếp nhận</dt><dd class="text-slate-900 font-semibold">{{ $report->created_at->format('d/m/Y H:i') }}</dd></div>
                <div class="flex"><dt class="text-slate-500 uppercase text-xs tracking-widest font-bold w-32 shrink-0">IP</dt><dd class="font-mono text-slate-700 text-xs">{{ $report->ip }}</dd></div>
            </dl>

            <div class="mt-6 pt-6 border-t border-slate-100">
                <h3 class="text-sm font-bold uppercase tracking-widest text-slate-500 mb-3">Nội dung tố giác</h3>
                <div class="text-slate-800 leading-relaxed whitespace-pre-line">{{ $report->content }}</div>
            </div>
        </div>

        @if(!$report->anonymous)
        <div class="card card-padded">
            <h3 class="font-bold text-slate-900 mb-4"><i class="fa-solid fa-user text-brand-red"></i> Người tố giác</h3>
            <dl class="grid sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
                <div class="flex"><dt class="text-slate-500 uppercase text-xs tracking-widest font-bold w-24 shrink-0">Họ tên</dt><dd class="text-slate-900 font-semibold">{{ $report->reporter_name ?? '—' }}</dd></div>
                <div class="flex"><dt class="text-slate-500 uppercase text-xs tracking-widest font-bold w-24 shrink-0">SĐT</dt><dd class="text-slate-900 font-semibold font-mono">{{ $report->reporter_phone ?? '—' }}</dd></div>
                <div class="flex"><dt class="text-slate-500 uppercase text-xs tracking-widest font-bold w-24 shrink-0">Email</dt><dd class="text-slate-900 font-semibold">{{ $report->reporter_email ?? '—' }}</dd></div>
                <div class="flex"><dt class="text-slate-500 uppercase text-xs tracking-widest font-bold w-24 shrink-0">Địa chỉ</dt><dd class="text-slate-900 font-semibold">{{ $report->reporter_address ?? '—' }}</dd></div>
            </dl>
        </div>
        @endif
    </div>

    <aside class="space-y-5">
        <form action="{{ route('admin.crime-reports.update', $report) }}" method="POST" class="card card-padded">
            @csrf @method('PUT')
            <h3 class="font-bold text-slate-900 mb-4"><i class="fa-solid fa-clipboard-check text-brand-red"></i> Xử lý</h3>

            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                @foreach(\App\Models\CrimeReport::STATUSES as $k => $v)
                <option value="{{ $k }}" {{ $report->status === $k ? 'selected' : '' }}>{{ $v['label'] }}</option>
                @endforeach
            </select>

            <label class="form-label mt-4">Ghi chú nội bộ</label>
            <textarea name="admin_note" rows="6" class="form-textarea" placeholder="Ghi chú quá trình xử lý...">{{ $report->admin_note }}</textarea>

            <div class="mt-5 flex gap-2">
                <button class="btn btn-primary flex-1 justify-center"><i class="fa-solid fa-save"></i> Cập nhật</button>
                <a href="{{ route('admin.crime-reports.index') }}" class="btn btn-secondary">Quay lại</a>
            </div>
        </form>
    </aside>
</div>
@endsection
