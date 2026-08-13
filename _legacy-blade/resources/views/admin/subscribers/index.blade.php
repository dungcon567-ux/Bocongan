@extends('layouts.admin')
@section('title', 'Người đăng ký nhận tin')
@section('breadcrumb', 'Tương tác công dân')
@section('page_title', 'Người đăng ký nhận tin')

@section('content')
<div class="card overflow-hidden">
    <div class="p-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
        <form class="flex flex-wrap gap-2 flex-1 min-w-0">
            <div class="relative flex-1 min-w-[200px] max-w-md">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                <input name="s" value="{{ request('s') }}" placeholder="Tìm theo email..." class="form-input pl-9">
            </div>
            <button class="btn btn-secondary"><i class="fa-solid fa-filter"></i></button>
        </form>
        <a href="{{ route('admin.subscribers.export') }}" class="btn btn-primary"><i class="fa-solid fa-file-csv"></i> Xuất CSV</a>
    </div>
    <table class="table table-cards">
        <thead><tr>
            <th>#</th>
            <th>Email</th>
            <th>Tên</th>
            <th class="text-center">Trạng thái</th>
            <th class="text-right">Đăng ký lúc</th>
            <th class="text-right">Thao tác</th>
        </tr></thead>
        <tbody>
            @forelse($subscribers as $s)
            <tr>
                <td class="text-slate-400 font-mono">{{ $s->id }}</td>
                <td><strong class="text-slate-900 font-mono">{{ $s->email }}</strong></td>
                <td>{{ $s->name ?? '—' }}</td>
                <td class="text-center">@if($s->is_active)<span class="badge badge-green">Hoạt động</span>@else<span class="badge badge-gray">Tắt</span>@endif</td>
                <td class="text-right text-xs text-slate-500">{{ $s->created_at?->format('d/m/Y H:i') }}</td>
                <td class="text-right">
                    <form method="POST" action="{{ route('admin.subscribers.destroy', $s) }}" onsubmit="return confirm('Huỷ đăng ký?')" class="inline">@csrf @method('DELETE')<button class="btn btn-danger px-2 py-1.5"><i class="fa-solid fa-trash"></i></button></form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center py-12 text-slate-500">Chưa có người đăng ký nào.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($subscribers->hasPages())<div class="p-4 border-t border-slate-100">{{ $subscribers->links() }}</div>@endif
</div>
@endsection
