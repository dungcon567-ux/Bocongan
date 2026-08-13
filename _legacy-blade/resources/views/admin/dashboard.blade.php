@extends('layouts.admin')

@section('title', 'Tổng quan')
@section('breadcrumb', 'Quản trị')
@section('page_title', 'Tổng quan hệ thống')

@section('content')

{{-- Báo nhanh: tố giác mới --}}
@if(($totals['reports_new'] ?? 0) > 0)
<a href="{{ route('admin.crime-reports.index', ['status' => 'moi']) }}"
   class="block mb-5 p-4 rounded-lg bg-gradient-to-r from-rose-600 to-rose-700 text-white shadow-md hover:shadow-lg transition flex items-center justify-between">
    <div class="flex items-center gap-3">
        <i class="fa-solid fa-bullhorn text-2xl"></i>
        <div>
            <div class="font-bold">Bạn có {{ $totals['reports_new'] }} tin báo tố giác mới chưa xử lý</div>
            <div class="text-xs text-white/80">Vui lòng xem xét và xử lý kịp thời</div>
        </div>
    </div>
    <i class="fa-solid fa-arrow-right"></i>
</a>
@endif

{{-- ============= KPI CARDS ============= --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @php
        $kpis = [
            ['label' => 'Bài viết',         'val' => $totals['posts'],     'sub' => $featured['posts'].' nổi bật',                                                                  'icon' => 'newspaper',  'from' => '#a8071a', 'to' => '#7a0712', 'shadow' => 'rgba(168,7,26,.5)'],
            ['label' => 'Lượt xem',         'val' => $totals['views'],     'sub' => 'Tổng tích lũy',                                                                                'icon' => 'eye',        'from' => '#1e40af', 'to' => '#1e3a8a', 'shadow' => 'rgba(30,64,175,.5)'],
            ['label' => 'Văn bản',          'val' => $totals['documents'], 'sub' => 'Pháp luật & chỉ đạo',                                                                          'icon' => 'scroll',     'from' => '#7c3aed', 'to' => '#6d28d9', 'shadow' => 'rgba(124,58,237,.5)'],
            ['label' => 'Truy cập hôm nay', 'val' => $totals['visits']['today'] ?? 0, 'sub' => 'Tổng: '.number_format($totals['visits']['total'] ?? 0),                              'icon' => 'chart-line', 'from' => '#0d9488', 'to' => '#0f766e', 'shadow' => 'rgba(13,148,136,.5)'],
        ];
    @endphp
    @foreach($kpis as $k)
    <div class="kpi" style="--kpi-from: {{ $k['from'] }}; --kpi-to: {{ $k['to'] }}; --kpi-shadow: {{ $k['shadow'] }};">
        <div class="flex items-start justify-between">
            <div>
                <div class="kpi-label">{{ $k['label'] }}</div>
                <div class="kpi-num" data-counter="{{ $k['val'] }}">0</div>
                <div class="kpi-sub">{{ $k['sub'] }}</div>
            </div>
            <div class="kpi-icon">
                <i class="fa-solid fa-{{ $k['icon'] }}"></i>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- ============= CHART + TOP CATEGORIES ============= --}}
<div class="grid lg:grid-cols-3 gap-4 mb-6">
    <div class="card lg:col-span-2 card-padded">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="font-bold text-slate-900 text-base">Bài viết theo ngày</h3>
                <p class="text-sm text-slate-500">14 ngày gần nhất</p>
            </div>
            <div class="flex items-center gap-2 text-xs">
                <span class="badge badge-red"><i class="fa-solid fa-circle text-[6px]"></i> Bài đăng</span>
            </div>
        </div>
        <div style="height: 280px"><canvas id="postsChart"></canvas></div>
    </div>

    <div class="card card-padded">
        <div class="mb-5">
            <h3 class="font-bold text-slate-900 text-base">Top chuyên mục</h3>
            <p class="text-sm text-slate-500">Theo số lượng bài viết</p>
        </div>
        <ul class="space-y-3">
            @php($maxCount = max($topCategories->max('posts_count') ?? 1, 1))
            @foreach($topCategories as $c)
            <li>
                <div class="flex items-center justify-between text-sm mb-1.5">
                    <span class="flex items-center gap-2 truncate">
                        <span class="w-2 h-2 rounded-full shrink-0" style="background: {{ $c->color ?? '#a8071a' }}"></span>
                        <span class="font-semibold text-slate-900 truncate">{{ $c->name }}</span>
                    </span>
                    <span class="text-slate-500 font-mono">{{ $c->posts_count }}</span>
                </div>
                <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full rounded-full transition-all" style="width: {{ ($c->posts_count / $maxCount) * 100 }}%; background: {{ $c->color ?? '#a8071a' }}"></div>
                </div>
            </li>
            @endforeach
        </ul>
    </div>
</div>

{{-- ============= RECENT POSTS + POPULAR ============= --}}
<div class="grid lg:grid-cols-3 gap-4 mb-6">
    <div class="card lg:col-span-2 overflow-hidden">
        <div class="flex items-center justify-between p-5 border-b border-slate-100">
            <div>
                <h3 class="font-bold text-slate-900 text-base">Bài viết gần đây</h3>
                <p class="text-sm text-slate-500">8 bài mới nhất</p>
            </div>
            <a href="{{ route('admin.posts.index') }}" class="text-sm text-brand-red font-semibold hover:underline">Xem tất cả →</a>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>Tiêu đề</th>
                    <th class="hidden md:table-cell">Chuyên mục</th>
                    <th class="text-center">Trạng thái</th>
                    <th class="text-right">Ngày</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentPosts as $p)
                <tr>
                    <td>
                        <a href="{{ route('admin.posts.edit', $p) }}" class="font-semibold text-slate-900 hover:text-brand-red line-clamp-1">{{ $p->title }}</a>
                        <div class="text-xs text-slate-500 mt-0.5"><i class="fa-regular fa-eye mr-1"></i>{{ number_format($p->views) }}</div>
                    </td>
                    <td class="hidden md:table-cell">
                        <span class="badge" style="background: {{ $p->category->color ?? '#a8071a' }}15; color: {{ $p->category->color ?? '#a8071a' }}">
                            {{ $p->category->name }}
                        </span>
                    </td>
                    <td class="text-center">
                        @if($p->is_featured)<span class="badge badge-yellow"><i class="fa-solid fa-star text-[8px]"></i> Nổi bật</span>@endif
                        @if($p->is_hot)<span class="badge badge-red"><i class="fa-solid fa-fire text-[8px]"></i> Hot</span>@endif
                        @if(!$p->is_featured && !$p->is_hot)<span class="badge badge-gray">Bình thường</span>@endif
                    </td>
                    <td class="text-right text-xs text-slate-500 whitespace-nowrap">{{ $p->published_at?->format('d/m/Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="card overflow-hidden">
        <div class="p-5 border-b border-slate-100">
            <h3 class="font-bold text-slate-900 text-base"><i class="fa-solid fa-fire text-rose-500"></i> Phổ biến nhất</h3>
            <p class="text-sm text-slate-500">Theo lượt xem</p>
        </div>
        <ul class="divide-y divide-slate-100">
            @foreach($popularPosts as $i => $p)
            <li class="p-4 flex gap-3 hover:bg-slate-50 transition">
                <span class="font-display text-3xl text-brand-red/40 leading-none w-8 shrink-0">{{ str_pad($i+1, 2, '0', STR_PAD_LEFT) }}</span>
                <div class="min-w-0 flex-1">
                    <a href="{{ route('admin.posts.edit', $p) }}" class="text-sm font-semibold text-slate-900 hover:text-brand-red leading-snug line-clamp-2">{{ $p->title }}</a>
                    <div class="text-xs text-slate-500 mt-1">
                        <i class="fa-regular fa-eye mr-1"></i>{{ number_format($p->views) }}
                        <span class="mx-1.5 text-slate-300">·</span>
                        {{ $p->category->name }}
                    </div>
                </div>
            </li>
            @endforeach
        </ul>
    </div>
</div>

{{-- ============= QUICK ACTIONS ============= --}}
<div class="card card-padded">
    <h3 class="font-bold text-slate-900 text-base mb-4">Thao tác nhanh</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
        @foreach([
            ['route'=>'admin.posts.create',       'icon'=>'plus',          'label'=>'Bài viết mới',    'color'=>'#a8071a'],
            ['route'=>'admin.categories.create',  'icon'=>'folder-plus',   'label'=>'Chuyên mục',      'color'=>'#7c3aed'],
            ['route'=>'admin.banners.create',     'icon'=>'image',         'label'=>'Banner',          'color'=>'#2563eb'],
            ['route'=>'admin.leaders.create',     'icon'=>'user-plus',     'label'=>'Lãnh đạo',        'color'=>'#059669'],
            ['route'=>'admin.services.create',    'icon'=>'bolt',          'label'=>'Dịch vụ công',    'color'=>'#d97706'],
            ['route'=>'admin.settings.index',     'icon'=>'gear',          'label'=>'Cấu hình',        'color'=>'#475569'],
        ] as $qa)
        <a href="{{ route($qa['route']) }}"
           class="flex flex-col items-center gap-2 p-4 border border-slate-200 rounded-lg hover:border-brand-red hover:bg-rose-50/50 transition group">
            <div class="w-10 h-10 rounded-lg grid place-items-center transition group-hover:scale-110"
                 style="background: {{ $qa['color'] }}15; color: {{ $qa['color'] }}">
                <i class="fa-solid fa-{{ $qa['icon'] }}"></i>
            </div>
            <span class="text-xs font-semibold text-slate-700 group-hover:text-brand-red text-center">{{ $qa['label'] }}</span>
        </a>
        @endforeach
    </div>
</div>

@endsection

@section('extra_js')
@verbatim
<script>
    // Counter animation
    document.querySelectorAll('[data-counter]').forEach(el => {
        const target = parseInt(el.dataset.counter || '0', 10);
        const dur = 1400; const t0 = performance.now();
        const step = (t) => {
            const p = Math.min((t - t0) / dur, 1);
            const eased = 1 - Math.pow(1 - p, 3);
            el.textContent = Math.floor(target * eased).toLocaleString('vi-VN');
            if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    });
</script>
@endverbatim
<script>
    const ctx = document.getElementById('postsChart');
    const labels = {!! json_encode($chartData->pluck('label')) !!};
    const data = {!! json_encode($chartData->pluck('value')) !!};
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Bài đăng',
                data: data,
                borderColor: '#fde047',
                backgroundColor: (c) => {
                    const g = c.chart.ctx.createLinearGradient(0, 0, 0, 280);
                    g.addColorStop(0, 'rgba(254,212,42,.35)');
                    g.addColorStop(1, 'rgba(254,212,42,0)');
                    return g;
                },
                borderWidth: 2.5,
                fill: true,
                tension: 0.35,
                pointRadius: 4,
                pointHoverRadius: 8,
                pointBackgroundColor: '#fde047',
                pointBorderColor: '#a8071a',
                pointBorderWidth: 2,
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: '#fde047',
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(6,8,15,.95)',
                    titleColor: '#fde047',
                    bodyColor: '#fff',
                    padding: 12,
                    borderColor: 'rgba(254,212,42,.4)',
                    borderWidth: 1,
                    titleFont: { weight: 700, size: 12 },
                    bodyFont: { size: 13 },
                    displayColors: false,
                }
            },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 11 } } },
                y: { grid: { color: 'rgba(255,255,255,.08)' }, ticks: { color: '#94a3b8', font: { size: 11 }, stepSize: 1 }, beginAtZero: true }
            }
        }
    });
</script>
@endsection
