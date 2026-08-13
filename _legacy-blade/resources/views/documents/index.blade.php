@extends('layouts.app')

@section('title', 'Văn bản pháp luật')
@section('description', 'Hệ thống văn bản chỉ đạo điều hành, văn bản pháp luật của Bộ Công an Việt Nam')

@section('content')

<section class="dx-section" style="padding-top: 5rem; padding-bottom: 2.5rem;">
    <div class="dx-container">
        <div class="dx-crumb">
            <a href="{{ route('home') }}"><i class="fa-solid fa-house me-1"></i>Trang chủ</a>
            <i class="fa-solid fa-chevron-right sep"></i>
            <span class="dx-grad" style="font-weight: 700;">Văn bản pháp luật</span>
        </div>
        <div class="dx-head">
            <span class="dx-kicker"><span class="dot"></span> Văn bản chỉ đạo điều hành</span>
            <h1 class="dx-title">Văn bản <span class="grad">pháp luật</span></h1>
            <p class="dx-lead">Cơ sở dữ liệu văn bản quy phạm pháp luật, chỉ đạo điều hành của Bộ Công an.</p>
        </div>
    </div>
</section>

<section class="dx-section" style="padding-top: 0; padding-bottom: 2rem;">
    <div class="dx-container">
        <form action="{{ route('documents.index') }}" method="GET" class="doc-filter dx-card dx-card--pad" style="padding: 1.5rem;" data-aos="fade-up">
            <div class="row g-3">
                <div class="col-lg-5">
                    <label class="dx-label">Tìm kiếm</label>
                    <div class="position-relative">
                        <i class="fa-solid fa-magnifying-glass position-absolute" style="left:14px;top:50%;transform:translateY(-50%);color:rgba(255,255,255,.4);font-size:13px;z-index:2;"></i>
                        <input name="s" value="{{ request('s') }}" placeholder="Theo tiêu đề hoặc số hiệu (vd: 02/2025)..." class="dx-input" style="padding-left:38px;">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <label class="dx-label">Loại văn bản</label>
                    <select name="type" class="dx-select">
                        <option value="">Tất cả</option>
                        @foreach(\App\Models\Document::TYPES as $k => $v)
                        <option value="{{ $k }}" {{ request('type') === $k ? 'selected' : '' }}>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-3 col-6">
                    <label class="dx-label">Trạng thái</label>
                    <select name="status" class="dx-select">
                        <option value="">Tất cả</option>
                        @foreach(\App\Models\Document::STATUSES as $k => $v)
                        <option value="{{ $k }}" {{ request('status') === $k ? 'selected' : '' }}>{{ $v['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-1 col-md-3 col-6">
                    <label class="dx-label">Năm</label>
                    <select name="year" class="dx-select">
                        <option value="">—</option>
                        @foreach($years as $y)<option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>@endforeach
                    </select>
                </div>
                <div class="col-lg-1 d-flex align-items-end">
                    <button class="dx-btn dx-btn-primary w-100" style="justify-content: center; padding: .9rem .6rem;">
                        <i class="fa-solid fa-filter"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>

@if($featured->isNotEmpty() && !request()->hasAny(['s','type','status','year']))
<section class="dx-section" style="padding-top: 1rem;">
    <div class="dx-container">
        <h2 class="dx-title text-center" style="font-size: clamp(1.5rem, 3vw, 2rem); margin-bottom: 2rem;">Văn bản <span class="grad">nổi bật</span></h2>
        <div class="doc-feat-grid">
            @foreach($featured as $i => $d)
            <a href="{{ route('documents.show', $d) }}" class="doc-feat-card" data-aos="fade-up" data-aos-delay="{{ ($i % 4) * 70 }}">
                <div class="dfc-head">
                    <span class="dfc-type">{{ $d->type_label }}</span>
                    <i class="fa-solid fa-file-pdf dfc-pdf"></i>
                </div>
                <div class="dfc-num">{{ $d->number }}</div>
                <h3>{{ $d->title }}</h3>
                <div class="dfc-foot"><i class="fa-regular fa-calendar"></i> {{ $d->issued_date?->format('d/m/Y') }}@if($d->effective_date)<span class="sep">·</span> HL: {{ $d->effective_date->format('d/m/Y') }}@endif</div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="dx-section" style="padding-top: 1rem;">
    <div class="dx-container">
        <div class="dx-card" style="overflow: hidden;">
            <div class="doc-list-head">
                <h2><i class="fa-solid fa-folder-open"></i> {{ $documents->total() }} văn bản</h2>
                <a href="{{ url('/feed') }}" class="rss-link"><i class="fa-solid fa-rss"></i> RSS Feed</a>
            </div>

            {{-- Desktop table --}}
            <div class="d-none d-md-block doc-table-wrap">
                <table class="doc-table">
                    <thead>
                        <tr>
                            <th>Số hiệu</th>
                            <th>Loại</th>
                            <th>Trích yếu</th>
                            <th class="text-center">Ngày BH</th>
                            <th class="text-center">Hiệu lực</th>
                            <th class="text-center">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($documents as $d)
                        <tr>
                            <td class="num">{{ $d->number }}</td>
                            <td><span class="badge-type">{{ $d->type_label }}</span></td>
                            <td>
                                <a href="{{ route('documents.show', $d) }}" class="doc-title-link">{{ $d->title }}</a>
                                @if($d->field)<div class="doc-field">Lĩnh vực: {{ $d->field }}</div>@endif
                            </td>
                            <td class="text-center muted">{{ $d->issued_date?->format('d/m/Y') ?? '—' }}</td>
                            <td class="text-center muted">{{ $d->effective_date?->format('d/m/Y') ?? '—' }}</td>
                            <td class="text-center">
                                @php($s = \App\Models\Document::STATUSES[$d->status] ?? null)
                                <span class="badge-st badge-st-{{ $s['badge'] ?? 'gray' }}">{{ $s['label'] ?? '—' }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="empty-row">
                            <i class="fa-regular fa-folder-open"></i>
                            <p>Không tìm thấy văn bản phù hợp.</p>
                        </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile cards --}}
            <div class="d-md-none doc-mobile">
                @forelse($documents as $d)
                <a href="{{ route('documents.show', $d) }}" class="doc-mobile-item">
                    <div class="dmi-head">
                        <span class="num">{{ $d->number }}</span>
                        @php($s = \App\Models\Document::STATUSES[$d->status] ?? null)
                        <span class="badge-st badge-st-{{ $s['badge'] ?? 'gray' }}">{{ $s['label'] ?? '—' }}</span>
                    </div>
                    <span class="badge-type">{{ $d->type_label }}</span>
                    <h3>{{ $d->title }}</h3>
                    <div class="dmi-meta">
                        @if($d->issued_date)<span><i class="fa-regular fa-calendar"></i> {{ $d->issued_date->format('d/m/Y') }}</span>@endif
                        @if($d->field)<span class="truncate">· {{ $d->field }}</span>@endif
                    </div>
                </a>
                @empty
                <div class="empty-mobile">
                    <i class="fa-regular fa-folder-open"></i>
                    <p>Không tìm thấy văn bản phù hợp.</p>
                </div>
                @endforelse
            </div>

            @if($documents->hasPages())
            <div class="doc-pagination pagination-pro">{!! $documents->onEachSide(1)->links() !!}</div>
            @endif
        </div>
    </div>
</section>

<style>
.doc-feat-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 1.25rem; }
.doc-feat-card { background: var(--d-glass); border: 1px solid var(--d-line); border-radius: 14px; padding: 1.4rem 1.3rem; text-decoration: none; color: inherit; backdrop-filter: blur(20px); transition: transform .4s cubic-bezier(.2,.8,.2,1), border-color .3s, box-shadow .35s; display: flex; flex-direction: column; }
.doc-feat-card:hover { transform: translateY(-5px); border-color: var(--d-line-hot); box-shadow: 0 20px 40px -16px rgba(0,0,0,.5); }
.dfc-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: .8rem; }
.dfc-type { font-size: 10px; font-weight: 800; letter-spacing: .15em; text-transform: uppercase; color: var(--d-gold); background: rgba(254,212,42,.08); border: 1px solid var(--d-line-hot); padding: .3rem .65rem; border-radius: 999px; }
.dfc-pdf { color: #fca5a5; font-size: 18px; }
.dfc-num { font-family: 'JetBrains Mono', monospace; font-size: 11px; color: var(--d-text-mute); margin-bottom: .35rem; letter-spacing: .03em; }
.doc-feat-card h3 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 14px; color: #fff; line-height: 1.4; margin: 0; flex: 1; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
.dfc-foot { margin-top: 1rem; padding-top: .8rem; border-top: 1px solid var(--d-line); font-size: 11.5px; color: var(--d-text-mute); }
.dfc-foot i { color: var(--d-gold); margin-right: .35rem; }
.dfc-foot .sep { margin: 0 .4rem; }

.doc-list-head { display: flex; align-items: center; justify-content: space-between; padding: 1.2rem 1.5rem; border-bottom: 1px solid var(--d-line); background: rgba(0,0,0,.15); }
.doc-list-head h2 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 1rem; color: #fff; margin: 0; display: inline-flex; align-items: center; gap: .55rem; }
.doc-list-head h2 i { color: var(--d-gold); font-size: 14px; }
.rss-link { color: var(--d-gold); font-size: 12px; font-weight: 700; text-decoration: none; text-transform: uppercase; letter-spacing: .15em; }
.rss-link i { margin-right: .35rem; }

.doc-table-wrap { overflow-x: auto; }
.doc-table { width: 100%; border-collapse: collapse; }
.doc-table thead th { background: rgba(0,0,0,.25); color: var(--d-gold); font-size: 11px; font-weight: 800; letter-spacing: .15em; text-transform: uppercase; padding: .9rem 1rem; text-align: left; border-bottom: 1px solid var(--d-line); }
.doc-table tbody td { padding: 1rem; border-bottom: 1px solid var(--d-line); font-size: 13.5px; color: var(--d-text); vertical-align: middle; }
.doc-table tbody tr:hover td { background: rgba(254,212,42,.04); }
.doc-table td.num { font-family: 'JetBrains Mono', monospace; font-size: 12px; color: var(--d-gold); font-weight: 600; letter-spacing: .03em; white-space: nowrap; }
.doc-table .doc-title-link { color: #fff; text-decoration: none; font-weight: 600; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; transition: color .2s; }
.doc-table .doc-title-link:hover { color: var(--d-gold); }
.doc-table .doc-field { font-size: 11.5px; color: var(--d-text-mute); margin-top: .35rem; }
.doc-table .muted { color: var(--d-text-mute); font-size: 12.5px; white-space: nowrap; }
.badge-type { display: inline-block; padding: .25rem .65rem; font-size: 10px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; background: rgba(168,7,26,.18); color: #fca5a5; border: 1px solid rgba(168,7,26,.35); border-radius: 999px; }
.badge-st { display: inline-block; padding: .3rem .7rem; font-size: 10px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; border-radius: 999px; }
.badge-st-green, .badge-st-success { background: rgba(34,197,94,.15); color: #4ade80; border: 1px solid rgba(34,197,94,.35); }
.badge-st-red, .badge-st-danger { background: rgba(220,38,38,.15); color: #fca5a5; border: 1px solid rgba(220,38,38,.35); }
.badge-st-blue, .badge-st-info { background: rgba(59,130,246,.15); color: #93c5fd; border: 1px solid rgba(59,130,246,.35); }
.badge-st-yellow, .badge-st-warning { background: rgba(254,212,42,.15); color: var(--d-gold); border: 1px solid var(--d-line-hot); }
.badge-st-gray { background: rgba(255,255,255,.06); color: var(--d-text-mute); border: 1px solid var(--d-line); }
.empty-row { text-align: center; padding: 4rem 1rem; color: var(--d-text-mute); }
.empty-row i { font-size: 2.5rem; color: var(--d-line-hot); margin-bottom: .8rem; display: block; }

.doc-mobile { display: flex; flex-direction: column; }
.doc-mobile-item { display: block; padding: 1.2rem 1.3rem; border-bottom: 1px solid var(--d-line); text-decoration: none; color: inherit; transition: background .2s; }
.doc-mobile-item:hover { background: rgba(254,212,42,.04); }
.doc-mobile-item:last-child { border-bottom: 0; }
.dmi-head { display: flex; justify-content: space-between; align-items: center; gap: .5rem; margin-bottom: .6rem; }
.dmi-head .num { font-family: 'JetBrains Mono', monospace; font-size: 11.5px; color: var(--d-gold); font-weight: 700; }
.doc-mobile-item h3 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 600; font-size: 14px; color: #fff; line-height: 1.4; margin: .5rem 0; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
.dmi-meta { font-size: 11.5px; color: var(--d-text-mute); display: flex; flex-wrap: wrap; gap: .8rem; }
.dmi-meta i { color: var(--d-gold); margin-right: .25rem; }
.empty-mobile { padding: 3rem 1rem; text-align: center; color: var(--d-text-mute); }
.empty-mobile i { font-size: 2.5rem; color: var(--d-line-hot); margin-bottom: .8rem; display: block; }

.doc-pagination { padding: 1.5rem; border-top: 1px solid var(--d-line); }
</style>
@endsection
