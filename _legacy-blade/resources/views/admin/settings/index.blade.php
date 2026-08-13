@extends('layouts.admin')
@section('title', 'Cấu hình')
@section('breadcrumb', 'Hệ thống')
@section('page_title', 'Cấu hình hệ thống')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST" class="max-w-4xl">
    @csrf @method('PUT')

    @php
        $labels = [
            'site_name' => 'Tên cổng thông tin',
            'site_short_name' => 'Tên viết tắt',
            'site_slogan' => 'Slogan',
            'address' => 'Địa chỉ chính',
            'address_alt' => 'Địa chỉ phụ',
            'email' => 'Email liên hệ',
            'website_main' => 'Website chính',
            'website_alt' => 'Website phụ',
            'website_en' => 'Website Tiếng Anh',
            'hotline_main' => 'Hotline chính',
            'copyright' => 'Bản quyền',
        ];
        $groupNames = [
            'general' => ['title' => 'Cấu hình chung', 'icon' => 'gear'],
            'contact' => ['title' => 'Thông tin liên hệ', 'icon' => 'address-card'],
        ];
    @endphp

    <div class="space-y-5">
        @foreach($settings as $group => $items)
        <div class="card card-padded">
            <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
                <div class="w-10 h-10 rounded-lg bg-rose-50 text-brand-red grid place-items-center">
                    <i class="fa-solid fa-{{ $groupNames[$group]['icon'] ?? 'circle-info' }}"></i>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900">{{ $groupNames[$group]['title'] ?? ucfirst($group) }}</h3>
                    <p class="text-xs text-slate-500">{{ count($items) }} mục</p>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                @foreach($items as $s)
                <div class="@if(in_array($s->key, ['site_slogan','copyright'])) md:col-span-2 @endif">
                    <label class="form-label">{{ $labels[$s->key] ?? $s->key }}</label>
                    @if(strlen($s->value ?? '') > 80 || in_array($s->key, ['site_slogan','copyright']))
                        <textarea name="settings[{{ $s->key }}]" rows="2" class="form-textarea">{{ $s->value }}</textarea>
                    @else
                        <input name="settings[{{ $s->key }}]" value="{{ $s->value }}" class="form-input">
                    @endif
                    <p class="form-help font-mono">{{ $s->key }}</p>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-6 sticky bottom-4 z-10">
        <div class="card card-padded flex items-center justify-between">
            <p class="text-sm text-slate-600">Thay đổi sẽ được áp dụng ngay sau khi lưu.</p>
            <button class="btn btn-primary"><i class="fa-solid fa-save"></i> Lưu cấu hình</button>
        </div>
    </div>
</form>
@endsection
