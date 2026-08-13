@extends('layouts.app')

@section('title', 'Tìm kiếm')

@section('content')

<section class="dx-section" style="padding-top: 5rem; padding-bottom: 2rem;">
    <div class="dx-container">
        <div class="dx-crumb">
            <a href="{{ route('home') }}"><i class="fa-solid fa-house me-1"></i>Trang chủ</a>
            <i class="fa-solid fa-chevron-right sep"></i>
            <span class="dx-grad" style="font-weight: 700;">Tìm kiếm</span>
        </div>
        <div class="dx-head">
            <span class="dx-kicker"><span class="dot"></span> Tra cứu thông tin</span>
            <h1 class="dx-title">
                @if($q) Kết quả cho <span class="grad">"{{ $q }}"</span> @else Tìm kiếm <span class="grad">toàn cổng</span> @endif
            </h1>
        </div>

        <form action="{{ route('search') }}" method="GET" class="search-form" data-aos="fade-up">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input name="q" value="{{ $q }}" placeholder="Nhập từ khoá: tin tức, văn bản, dịch vụ, đơn vị..." autofocus>
            <button type="submit" class="dx-btn dx-btn-primary">Tìm kiếm</button>
        </form>
    </div>
</section>

@if($q === '')
<section class="dx-section">
    <div class="dx-container-narrow">
        <div class="dx-card dx-card--pad text-center" style="padding: 4rem 2rem;" data-aos="zoom-in">
            <i class="fa-solid fa-keyboard" style="font-size: 4rem; color: var(--d-gold); margin-bottom: 1.5rem; opacity: .6;"></i>
            <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; color: #fff; margin-bottom: .5rem;">Bắt đầu tìm kiếm</h3>
            <p style="color: var(--d-text-mute); margin: 0;">Nhập từ khoá vào ô tìm kiếm để tra cứu tin tức, văn bản, dịch vụ công và đơn vị.</p>
        </div>
    </div>
</section>
@else
<section class="dx-section">
    <div class="dx-container">
        <div class="d-flex align-items-center mb-4">
            <h2 class="dx-title" style="font-size: 1.4rem; margin: 0; display: inline-flex; align-items: center; gap: .75rem;">
                <span style="width: 4px; height: 22px; background: linear-gradient(180deg, var(--d-red), var(--d-gold)); display: inline-block;"></span>
                <i class="fa-solid fa-newspaper" style="color: var(--d-gold); font-size: .9em;"></i> Bài viết
            </h2>
            <span style="color: var(--d-text-mute); font-size: 13px; margin-left: auto;">{{ $posts->total() }} kết quả</span>
        </div>

        @if($posts->isNotEmpty())
        <div class="search-posts">
            @foreach($posts as $i => $p)
            <a href="{{ route('posts.show', $p->slug) }}" class="search-post" data-aos="fade-up" data-aos-delay="{{ ($i % 6) * 50 }}">
                <div class="sp-thumb">
                    @if($p->thumbnail)<img src="{{ $p->thumbnail }}" alt="{{ $p->title }}" loading="lazy">
                    @else<div class="sp-fallback" style="background: linear-gradient(135deg, {{ $p->category->color ?? '#a8071a' }}, #0d1929);"><i class="fa-solid fa-newspaper"></i></div>@endif
                </div>
                <div class="sp-body">
                    <span class="sp-cat">{{ $p->category->name }}</span>
                    <h3>{{ $p->title }}</h3>
                    <div class="sp-meta"><i class="fa-regular fa-clock"></i> {{ $p->published_at?->diffForHumans() }}</div>
                </div>
            </a>
            @endforeach
        </div>
        <div class="mt-4 pagination-pro">{{ $posts->onEachSide(1)->links('pagination::tailwind') }}</div>
        @else
        <div class="dx-card dx-card--pad text-center" style="padding: 3rem;">
            <p style="color: var(--d-text-mute); margin: 0;">Không có bài viết phù hợp.</p>
        </div>
        @endif

        @if($services->isNotEmpty())
        <div style="margin-top: 4rem;">
            <div class="d-flex align-items-center mb-4">
                <h2 class="dx-title" style="font-size: 1.4rem; margin: 0; display: inline-flex; align-items: center; gap: .75rem;">
                    <span style="width: 4px; height: 22px; background: linear-gradient(180deg, var(--d-red), var(--d-gold)); display: inline-block;"></span>
                    <i class="fa-solid fa-bolt" style="color: var(--d-gold); font-size: .9em;"></i> Dịch vụ công
                </h2>
                <span style="color: var(--d-text-mute); font-size: 13px; margin-left: auto;">{{ $services->count() }} kết quả</span>
            </div>
            <div class="row g-3">
                @foreach($services as $svc)
                <div class="col-md-6 col-lg-3">
                    <a href="{{ $svc->url ?? '#' }}" target="_blank" rel="noopener" class="dx-card d-block p-3 text-decoration-none">
                        <div style="width:48px;height:48px;display:grid;place-items:center;background:linear-gradient(135deg,var(--d-red),var(--d-red-dark));color:var(--d-gold);border-radius:12px;font-size:18px;margin-bottom:.8rem;box-shadow:0 8px 18px -6px rgba(168,7,26,.4);"><i class="fa-solid fa-{{ $svc->icon ?? 'bolt' }}"></i></div>
                        <h4 style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:#fff;font-size:14px;margin:0 0 .4rem;line-height:1.3;">{{ $svc->name }}</h4>
                        <p style="color:var(--d-text-mute);font-size:12px;line-height:1.5;margin:0;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">{{ $svc->description }}</p>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @if($departments->isNotEmpty())
        <div style="margin-top: 4rem;">
            <div class="d-flex align-items-center mb-4">
                <h2 class="dx-title" style="font-size: 1.4rem; margin: 0; display: inline-flex; align-items: center; gap: .75rem;">
                    <span style="width: 4px; height: 22px; background: linear-gradient(180deg, var(--d-red), var(--d-gold)); display: inline-block;"></span>
                    <i class="fa-solid fa-sitemap" style="color: var(--d-gold); font-size: .9em;"></i> Đơn vị
                </h2>
                <span style="color: var(--d-text-mute); font-size: 13px; margin-left: auto;">{{ $departments->count() }} kết quả</span>
            </div>
            <div class="row g-3">
                @foreach($departments as $d)
                <div class="col-md-6 col-lg-3">
                    <div class="dx-card p-3 d-flex gap-3 align-items-start">
                        <div style="width:40px;height:40px;display:grid;place-items:center;background:linear-gradient(135deg,var(--d-red),var(--d-red-dark));color:var(--d-gold);border-radius:10px;font-size:14px;flex-shrink:0;"><i class="fa-solid fa-{{ $d->icon ?? 'building-shield' }}"></i></div>
                        <div style="min-width:0;">
                            @if($d->short_name)<div style="font-size:10px;color:var(--d-gold);font-weight:700;letter-spacing:.15em;">{{ $d->short_name }}</div>@endif
                            <div style="color:#fff;font-size:12.5px;font-weight:600;line-height:1.3;margin-top:2px;">{{ $d->name }}</div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @if($posts->isEmpty() && $services->isEmpty() && $departments->isEmpty())
        <div class="dx-card dx-card--pad text-center" style="padding: 4rem 2rem;" data-aos="zoom-in">
            <i class="fa-solid fa-face-frown" style="font-size: 4rem; color: var(--d-line-hot); margin-bottom: 1.2rem;"></i>
            <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; color: #fff; margin-bottom: .5rem;">Không tìm thấy kết quả</h3>
            <p style="color: var(--d-text-mute); margin: 0;">Hãy thử từ khoá khác hoặc kiểm tra chính tả.</p>
        </div>
        @endif
    </div>
</section>
@endif

<style>
.search-form { position: relative; max-width: 720px; margin: 2rem auto 0; background: var(--d-glass); border: 1px solid var(--d-line); border-radius: 999px; padding: .5rem; display: flex; align-items: center; gap: .5rem; backdrop-filter: blur(20px); box-shadow: 0 16px 40px -16px rgba(0,0,0,.5); transition: border-color .25s; }
.search-form:focus-within { border-color: var(--d-line-hot); box-shadow: 0 24px 60px -16px rgba(0,0,0,.6), 0 0 0 3px rgba(254,212,42,.1); }
.search-form i.fa-magnifying-glass { color: var(--d-gold); padding: 0 .5rem 0 1.2rem; font-size: 15px; }
.search-form input { flex: 1; background: transparent; border: 0; outline: 0; color: #fff; font-size: 15px; padding: .9rem .5rem; }
.search-form input::placeholder { color: rgba(255,255,255,.4); }

.search-posts { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1.25rem; }
.search-post { background: var(--d-glass); border: 1px solid var(--d-line); border-radius: 14px; overflow: hidden; backdrop-filter: blur(20px); text-decoration: none; color: inherit; transition: transform .4s, border-color .3s, box-shadow .35s; display: flex; flex-direction: column; }
.search-post:hover { transform: translateY(-5px); border-color: var(--d-line-hot); box-shadow: 0 20px 40px -16px rgba(0,0,0,.5); }
.sp-thumb { position: relative; aspect-ratio: 16 / 10; overflow: hidden; background: var(--d-navy); }
.sp-thumb img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform 1s; }
.search-post:hover .sp-thumb img { transform: scale(1.06); }
.sp-fallback { position: absolute; inset: 0; display: grid; place-items: center; color: rgba(255,255,255,.25); font-size: 2.5rem; }
.sp-body { padding: 1rem 1.1rem 1.2rem; flex: 1; display: flex; flex-direction: column; }
.sp-cat { font-size: 10px; color: var(--d-gold); text-transform: uppercase; letter-spacing: .15em; font-weight: 800; }
.sp-body h3 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 14px; color: #fff; line-height: 1.35; margin: .5rem 0 .7rem; transition: color .2s; flex: 1; }
.search-post:hover h3 { color: var(--d-gold); }
.sp-meta { font-size: 11px; color: var(--d-text-mute); }
.sp-meta i { color: var(--d-gold); margin-right: .25rem; }
</style>
@endsection
