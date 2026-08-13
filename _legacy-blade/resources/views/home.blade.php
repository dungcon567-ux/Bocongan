@extends('layouts.app')

@section('title', $settings['site_name'] ?? 'Bộ Công an Việt Nam')

@section('extra_css')
<style>
/* Home-specific accents (same dx-* base as other pages) */
.stat-ico { width: 48px; height: 48px; margin: 0 auto .8rem; display: grid; place-items: center; background: linear-gradient(135deg, var(--d-red), var(--d-red-dark)); color: var(--d-gold); border-radius: 12px; font-size: 18px; box-shadow: 0 8px 20px -6px rgba(168,7,26,.5); }
.stat-num { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: clamp(1.8rem, 3.5vw, 2.6rem); line-height: 1; background: linear-gradient(135deg, var(--d-gold), var(--d-gold-2)); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; letter-spacing: -0.04em; }
.stat-lbl { color: var(--d-text-mute); font-size: 11px; text-transform: uppercase; letter-spacing: .2em; margin-top: .5rem; font-weight: 600; }

/* News cards */
.home-news-card { text-decoration: none; color: inherit; display: flex; flex-direction: column; padding: 0; }
.hnc-thumb { position: relative; aspect-ratio: 16 / 10; overflow: hidden; background: var(--d-navy); border-radius: 16px 16px 0 0; }
.hnc-thumb img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform 1s cubic-bezier(.2,.8,.2,1); }
.home-news-card:hover .hnc-thumb img { transform: scale(1.06); }
.hnc-fall { position: absolute; inset: 0; display: grid; place-items: center; color: rgba(254,212,42,.3); font-size: 3rem; }
.hnc-tag { position: absolute; top: .8rem; left: .8rem; z-index: 2; padding: .25rem .65rem; background: var(--d-gold); color: #4a060e; font-size: 10px; font-weight: 800; letter-spacing: .15em; text-transform: uppercase; border-radius: 999px; }
.hnc-body { padding: 1.2rem 1.4rem 1.4rem; flex: 1; display: flex; flex-direction: column; }
.hnc-body h3 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 1rem; color: #fff; line-height: 1.35; margin: 0 0 .6rem; transition: color .25s; }
.home-news-card:hover .hnc-body h3 { color: var(--d-gold); }
.hnc-body p { font-size: 12.5px; color: var(--d-text-mute); line-height: 1.55; margin: 0 0 .8rem; flex: 1; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.hnc-meta { display: flex; gap: 1rem; font-size: 11px; color: var(--d-text-mute); padding-top: .8rem; border-top: 1px solid var(--d-line); }
.hnc-meta i { color: var(--d-gold); margin-right: .25rem; }

/* Minister */
.home-minister { position: relative; overflow: hidden; }
.home-minister::before { content: ''; position: absolute; inset: 0; background: radial-gradient(circle at 85% 15%, rgba(254,212,42,.1), transparent 50%); pointer-events: none; }
.hm-photo { position: relative; aspect-ratio: 3 / 4; border-radius: 14px; overflow: hidden; box-shadow: 0 18px 50px -10px rgba(0,0,0,.5), 0 0 0 2px rgba(254,212,42,.25); }
.hm-photo img { width: 100%; height: 100%; object-fit: cover; object-position: top center; }
.hm-rank { position: absolute; top: .8rem; left: .8rem; padding: .3rem .7rem; background: linear-gradient(180deg, var(--d-gold), var(--d-gold-2)); color: #4a060e; font-size: 10px; font-weight: 800; letter-spacing: .2em; text-transform: uppercase; border-radius: 999px; box-shadow: 0 6px 14px rgba(0,0,0,.4); }
.hm-name { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: clamp(1.5rem, 3vw, 2.2rem); color: #fff; line-height: 1.05; letter-spacing: -0.025em; margin: .8rem 0 .4rem; }
.hm-pos { color: var(--d-gold); font-weight: 600; margin: 0 0 1.2rem; }
.hm-meta { display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; margin: 0; }
.hm-meta > div { background: rgba(255,255,255,.04); border: 1px solid var(--d-line); border-radius: 10px; padding: .8rem 1rem; }
.hm-meta dt { font-size: 10px; color: rgba(254,212,42,.85); text-transform: uppercase; letter-spacing: .2em; margin-bottom: .3rem; }
.hm-meta dd { margin: 0; font-weight: 600; font-size: 13px; color: #fff; }

/* Deputy cards */
.home-dep-card { padding: 0; overflow: hidden; }
.hdc-photo { position: relative; aspect-ratio: 4 / 3; overflow: hidden; background: linear-gradient(135deg, #0d1929, #1e3a8a); }
.hdc-photo img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: top center; transition: transform 1s; }
.home-dep-card:hover .hdc-photo img { transform: scale(1.06); }
.hdc-rank { position: absolute; top: .7rem; left: .7rem; padding: .25rem .6rem; background: linear-gradient(180deg, var(--d-gold), var(--d-gold-2)); color: #4a060e; font-size: 9.5px; font-weight: 800; letter-spacing: .2em; text-transform: uppercase; border-radius: 999px; box-shadow: 0 4px 12px rgba(0,0,0,.45); }
.hdc-body { padding: 1.2rem 1.4rem 1.4rem; }
.hdc-body h4 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 1.05rem; color: #fff; line-height: 1.2; letter-spacing: -0.015em; margin: 0 0 .3rem; }
.hdc-body p { color: var(--d-gold); font-size: 11px; text-transform: uppercase; letter-spacing: .15em; font-weight: 600; margin: 0 0 .8rem; }
.hdc-body dl { margin: .8rem 0 0; padding-top: .8rem; border-top: 1px solid var(--d-line); display: grid; gap: .35rem; }
.hdc-body dl > div { display: flex; gap: .55rem; font-size: 12px; }
.hdc-body dl dt { color: var(--d-text-mute); flex-shrink: 0; min-width: 60px; font-weight: 600; }
.hdc-body dl dd { margin: 0; color: var(--d-text); }

/* Service cards */
.home-svc-card { text-decoration: none; color: inherit; padding: 1.8rem 1.5rem; height: 100%; display: flex; flex-direction: column; }
.hsc-ico { width: 52px; height: 52px; display: grid; place-items: center; color: var(--d-gold); border-radius: 13px; font-size: 20px; margin-bottom: 1rem; box-shadow: 0 10px 22px -6px rgba(0,0,0,.4); transition: transform .45s cubic-bezier(.2,.8,.2,1); }
.home-svc-card:hover .hsc-ico { transform: rotateY(360deg) scale(1.05); }
.home-svc-card h4 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 1.1rem; color: #fff; margin: 0 0 .5rem; line-height: 1.25; }
.home-svc-card p { color: var(--d-text-mute); font-size: 13px; line-height: 1.55; margin: 0 0 1rem; flex: 1; }
.hsc-link { font-size: 11px; font-weight: 700; color: var(--d-gold); text-transform: uppercase; letter-spacing: .15em; display: flex; align-items: center; gap: .4rem; padding-top: .8rem; border-top: 1px solid var(--d-line); }
.hsc-link i { transition: transform .3s; }
.home-svc-card:hover .hsc-link i { transform: translateX(4px); }

/* Department cells */
.home-dept-cell { padding: 1.2rem; display: flex; align-items: center; gap: .9rem; text-decoration: none; color: inherit; }
.hdt-ico { width: 40px; height: 40px; display: grid; place-items: center; background: linear-gradient(135deg, var(--d-red), var(--d-red-dark)); color: var(--d-gold); border-radius: 10px; font-size: 14px; flex-shrink: 0; box-shadow: 0 6px 14px rgba(168,7,26,.35); }
.hdt-code { font-size: 10px; font-weight: 700; color: var(--d-gold); letter-spacing: .15em; }
.hdt-name { color: #fff; font-size: 12.5px; font-weight: 600; line-height: 1.3; margin-top: 2px; }

/* Hotline cards */
.home-hot-card { text-align: center; padding: 1.6rem 1rem; text-decoration: none; color: inherit; display: block; height: 100%; }
.hhc-ico { width: 48px; height: 48px; margin: 0 auto .8rem; display: grid; place-items: center; background: linear-gradient(135deg, var(--d-red), var(--d-red-dark)); color: var(--d-gold); border-radius: 50%; font-size: 16px; box-shadow: 0 8px 20px -6px rgba(168,7,26,.5); transition: transform .4s cubic-bezier(.2,.8,.2,1); }
.home-hot-card:hover .hhc-ico { transform: rotate(-8deg) scale(1.08); }
.hhc-num { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 1.4rem; background: linear-gradient(135deg, var(--d-gold), var(--d-gold-2)); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: .4rem; }
.home-hot-card h4 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 600; font-size: 13px; color: #fff; margin: 0; line-height: 1.3; }

/* ============================================================
   HERO 3D ACCENT
   ============================================================ */
.home-hero { position: relative; }
.home-hero-mesh { position: absolute; inset: 0; z-index: 1; pointer-events: none; overflow: hidden; }
.hh-blob { position: absolute; border-radius: 50%; filter: blur(110px); will-change: transform; }
.hh-b1 { width: 520px; height: 520px; top: -10%; left: 5%;  background: radial-gradient(circle, rgba(254,212,42,.35), transparent 70%); opacity: .35; animation: hhFloat1 18s ease-in-out infinite; }
.hh-b2 { width: 460px; height: 460px; top: 20%;  right: 0%;  background: radial-gradient(circle, rgba(168,7,26,.55), transparent 70%);  opacity: .4;  animation: hhFloat2 22s ease-in-out infinite; }
.hh-b3 { width: 540px; height: 540px; bottom: -15%; left: 35%; background: radial-gradient(circle, rgba(30,58,138,.45), transparent 70%); opacity: .35; animation: hhFloat3 26s ease-in-out infinite; }
@keyframes hhFloat1 { 0%,100% { transform: translate(0,0); } 50% { transform: translate(60px,40px); } }
@keyframes hhFloat2 { 0%,100% { transform: translate(0,0); } 50% { transform: translate(-80px,60px); } }
@keyframes hhFloat3 { 0%,100% { transform: translate(0,0); } 50% { transform: translate(40px,-50px); } }
@media (max-width: 768px) { .hh-blob { filter: blur(70px); } }

/* ============================================================
   HERO SPLIT
   ============================================================ */
.hero-split { display: grid; grid-template-columns: 1.1fr .9fr; gap: 3rem; align-items: center; padding: 2rem 0 4rem; }
@media (max-width: 992px) { .hero-split { grid-template-columns: 1fr; gap: 2rem; padding: 1rem 0 2rem; } }
.hero-left { text-align: left; }
.hero-title-left { font-size: clamp(2.2rem, 5vw, 4rem); margin: 1rem 0 1.2rem; }
.hero-lead-left { margin: 0 0 1.8rem; max-width: 540px; }
.hero-cta-row { display: flex; gap: 1rem; flex-wrap: wrap; }
@media (max-width: 992px) { .hero-left { text-align: center; } .hero-lead-left { margin-left: auto; margin-right: auto; } .hero-cta-row { justify-content: center; } }

/* ====== HERO LOGO 3D — Premium rotation + ripple waves + mouse tilt ====== */
.hero-right { display: flex; justify-content: center; align-items: center; }
.hero-logo-stage {
    position: relative;
    width: min(480px, 80vw);
    aspect-ratio: 1 / 1;
    display: grid;
    place-items: center;
    perspective: 1200px;
    perspective-origin: 50% 50%;
    --tilt-x: 0deg;
    --tilt-y: 0deg;
}

/* Conic gradient glow disc behind logo */
.conic-glow {
    position: absolute; inset: 8%;
    border-radius: 50%;
    background: conic-gradient(from 0deg,
        rgba(254,212,42,.7) 0%,
        rgba(168,7,26,.5) 25%,
        rgba(30,58,138,.45) 50%,
        rgba(168,7,26,.5) 75%,
        rgba(254,212,42,.7) 100%);
    filter: blur(32px);
    animation: conicSpin 9s linear infinite;
    z-index: 1;
}
@keyframes conicSpin { to { transform: rotate(360deg); } }

/* Ripple waves emanating outward */
.ripple-wave {
    position: absolute;
    top: 50%; left: 50%;
    width: 70%; height: 70%;
    margin: -35% 0 0 -35%;
    border: 2.5px solid rgba(254,212,42,.75);
    border-radius: 50%;
    opacity: 0;
    z-index: 2;
    pointer-events: none;
    animation: ripple 3s cubic-bezier(.2, .6, .2, 1) infinite;
}
.ripple-wave.w2 { animation-delay: 1s; border-color: rgba(255,90,112,.65); }
.ripple-wave.w3 { animation-delay: 2s; border-color: rgba(254,212,42,.5); }
@keyframes ripple {
    0%   { transform: scale(.5); opacity: 0; border-width: 5px; }
    10%  { opacity: 1; }
    100% { transform: scale(2); opacity: 0; border-width: 0.5px; }
}

/* Logo wrapper — 3D perspective, mouse-tracked tilt + slow continuous Y-rotation */
.hero-logo-3d {
    position: relative;
    width: 72%; height: 72%;
    z-index: 5;
    transform-style: preserve-3d;
    animation: logoFloat 4s ease-in-out infinite;
    transition: transform .35s cubic-bezier(.2, .8, .2, 1);
}
.hero-logo-tilt {
    width: 100%; height: 100%;
    transform-style: preserve-3d;
    transform: rotateX(var(--tilt-y, 0deg)) rotateY(var(--tilt-x, 0deg));
    transition: transform .25s cubic-bezier(.2, .8, .2, 1);
}
.hero-logo-inner {
    width: 100%; height: 100%;
    transform-style: preserve-3d;
    animation: logoSpin3D 14s linear infinite;
}
.hero-logo-inner img {
    width: 100%; height: 100%; object-fit: contain;
    filter: drop-shadow(0 16px 32px rgba(0,0,0,.5)) drop-shadow(0 0 40px rgba(254,212,42,.75));
    animation: logoBrightPulse 4s ease-in-out infinite;
}

@keyframes logoFloat {
    0%, 100% { transform: translateY(0); }
    50%      { transform: translateY(-18px); }
}
@keyframes logoSpin3D {
    0%   { transform: rotateY(0deg)   rotateX(8deg); }
    50%  { transform: rotateY(180deg) rotateX(-8deg); }
    100% { transform: rotateY(360deg) rotateX(8deg); }
}
@keyframes logoBrightPulse {
    0%, 100% { filter: drop-shadow(0 16px 32px rgba(0,0,0,.5)) drop-shadow(0 0 40px rgba(254,212,42,.75)) brightness(1); }
    50%      { filter: drop-shadow(0 16px 32px rgba(0,0,0,.5)) drop-shadow(0 0 70px rgba(254,212,42,1)) brightness(1.25); }
}

.hero-logo-3d:hover .hero-logo-inner { animation-play-state: paused; }
.hero-logo-3d:hover img { filter: drop-shadow(0 16px 32px rgba(0,0,0,.5)) drop-shadow(0 0 90px rgba(254,212,42,1)) brightness(1.4); animation-play-state: paused; }

/* Entrance animation — không phụ thuộc AOS */
@keyframes heroRightIn {
    0%   { opacity: 0; transform: scale(.7) translateY(20px); }
    100% { opacity: 1; transform: scale(1) translateY(0); }
}
.hero-right {
    animation: heroRightIn .9s cubic-bezier(.2,.8,.2,1) .3s both;
}

/* Đảm bảo animation logo luôn chạy kể cả khi prefers-reduced-motion bật */
@media (prefers-reduced-motion: reduce) {
    .conic-glow         { animation: conicSpin 9s linear infinite !important; }
    .ripple-wave        { animation: ripple 3s cubic-bezier(.2,.6,.2,1) infinite !important; }
    .ripple-wave.w2     { animation-delay: 1s !important; }
    .ripple-wave.w3     { animation-delay: 2s !important; }
    .hero-logo-3d       { animation: logoFloat 4s ease-in-out infinite !important; }
    .hero-logo-inner    { animation: logoSpin3D 14s linear infinite !important; }
    .hero-logo-inner img{ animation: logoBrightPulse 4s ease-in-out infinite !important; }
    .hero-right         { animation: heroRightIn .9s cubic-bezier(.2,.8,.2,1) .3s both !important; }
    .hh-blob            { animation: hhFloat1 18s ease-in-out infinite !important; display: block !important; }
}

@media (max-width: 768px) { .hero-logo-stage { width: min(360px, 80vw); } }
</style>
@endsection

@section('content')

{{-- ============== 1. HERO — Same dx-* style + 3D accent ============== --}}
<section class="dx-section home-hero" style="padding-top: 5rem; padding-bottom: 3rem; overflow: hidden;">
    <div class="home-hero-mesh" aria-hidden="true">
        <div class="hh-blob hh-b1"></div>
        <div class="hh-blob hh-b2"></div>
        <div class="hh-blob hh-b3"></div>
    </div>

    <div class="dx-container" style="position: relative; z-index: 4;">
        <div class="hero-split">
            {{-- LEFT: Text content --}}
            <div class="hero-left">
                <span class="dx-kicker" data-aos="fade-right"><span class="dot"></span> Cộng hoà XHCN Việt Nam · Nhiệm kỳ 2026—2031</span>
                <h1 class="dx-title hero-title-left" data-aos="fade-right" data-aos-delay="100">Bộ Công an <span class="grad">Việt Nam</span></h1>
                <p class="dx-lead hero-lead-left" data-aos="fade-right" data-aos-delay="200">Cổng thông tin điện tử chính thức của Bộ Công an — nơi tiếp nhận, công bố và phục vụ Nhân dân về công tác bảo đảm an ninh quốc gia, trật tự an toàn xã hội.</p>
                <div class="hero-cta-row" data-aos="fade-right" data-aos-delay="300">
                    <a href="{{ route('posts.index') }}" class="dx-btn dx-btn-primary magnetic"><span class="magnetic-inner"><i class="fa-solid fa-newspaper"></i> Tin tức mới nhất</span></a>
                    <button type="button" class="dx-btn dx-btn-ghost magnetic" data-bs-toggle="modal" data-bs-target="#crimeReportModal"><span class="magnetic-inner"><i class="fa-solid fa-bullhorn"></i> Tố giác tội phạm</span></button>
                </div>
            </div>

            {{-- RIGHT: 3D rotating logo with ripple waves & mouse tilt --}}
            <div class="hero-right">
                <div class="hero-logo-stage" id="heroLogoStage">
                    {{-- Concentric ripple waves emanating outward --}}
                    <span class="ripple-wave w1"></span>
                    <span class="ripple-wave w2"></span>
                    <span class="ripple-wave w3"></span>
                    {{-- Conic gradient glow disc --}}
                    <div class="conic-glow"></div>
                    {{-- Logo with 3D rotation (mouse-tracked tilt) --}}
                    <div class="hero-logo-3d" id="heroLogo3d">
                        <div class="hero-logo-tilt">
                            <div class="hero-logo-inner">
                                <img src="/images/emblem/cand-emblem.svg" alt="Huy hiệu Bộ Công an Việt Nam">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Stats card row — same dx-card style --}}
        <div class="row g-4 mt-2">
            @foreach([
                ['icon' => 'newspaper',       'val' => $stats['posts'],       'label' => 'Bài viết'],
                ['icon' => 'user-tie',        'val' => $stats['leaders'],     'label' => 'Lãnh đạo'],
                ['icon' => 'building-shield', 'val' => $stats['departments'], 'label' => 'Cục/Vụ'],
                ['icon' => 'bolt',            'val' => $stats['services'],    'label' => 'Dịch vụ công'],
            ] as $i => $s)
            <div class="col-6 col-lg-3">
                <div class="dx-card dx-card--pad text-center" data-aos="fade-up" data-aos-delay="{{ $i * 70 }}">
                    <div class="stat-ico"><i class="fa-solid fa-{{ $s['icon'] }}"></i></div>
                    <div class="stat-num" data-counter="{{ $s['val'] }}">0</div>
                    <div class="stat-lbl">{{ $s['label'] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============== 2. FEATURED NEWS ============== --}}
@if($featuredPosts->isNotEmpty())
<section class="dx-section">
    <div class="dx-container">
        <div class="dx-head">
            <span class="dx-kicker"><span class="dot"></span> Tin nổi bật</span>
            <h2 class="dx-title">Hoạt động <span class="grad">Bộ Công an</span></h2>
            <p class="dx-lead">Cập nhật các hoạt động chỉ đạo, điều hành quan trọng của lãnh đạo Bộ và toàn lực lượng CAND.</p>
        </div>

        <div class="row g-4">
            @foreach($featuredPosts->take(6) as $i => $p)
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('posts.show', $p->slug) }}" class="dx-card home-news-card" data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 80 }}">
                    <div class="hnc-thumb">
                        @if($p->thumbnail)
                            <img src="{{ $p->thumbnail }}" alt="{{ $p->title }}" loading="lazy">
                        @else
                            <div class="hnc-fall" style="background: linear-gradient(135deg, {{ $p->category->color ?? '#a8071a' }}, #0d1929);">
                                <i class="fa-solid fa-{{ $p->category->icon ?? 'newspaper' }}"></i>
                            </div>
                        @endif
                        <span class="hnc-tag">{{ $p->category->name }}</span>
                    </div>
                    <div class="hnc-body">
                        <h3>{{ $p->title }}</h3>
                        @if($p->excerpt)<p>{{ Str::limit(strip_tags($p->excerpt), 100) }}</p>@endif
                        <div class="hnc-meta">
                            <span><i class="fa-regular fa-clock"></i> {{ $p->published_at?->diffForHumans() }}</span>
                            <span><i class="fa-regular fa-eye"></i> {{ number_format($p->views ?? 0) }}</span>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-5" data-aos="fade-up">
            <a href="{{ route('posts.index') }}" class="dx-btn dx-btn-ghost">Xem tất cả tin tức <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
@endif

{{-- ============== 3. LEADERSHIP — Same style as About page ============== --}}
<section class="dx-section">
    <div class="dx-container">
        <div class="dx-head">
            <span class="dx-kicker"><span class="dot"></span> Tổ chức</span>
            <h2 class="dx-title">Lãnh đạo <span class="grad">Bộ Công An</span></h2>
            <p class="dx-lead">Tập thể lãnh đạo Bộ Công an nhiệm kỳ 2026—2031, kiên định lập trường tư tưởng vì An ninh Tổ Quốc.</p>
        </div>

        @if($minister)
        <div class="dx-card dx-card--pad home-minister" data-aos="fade-up" style="padding: 2.5rem;">
            <div class="row g-4 align-items-center">
                <div class="col-md-4">
                    <div class="hm-photo">
                        @if($minister->avatar)<img src="{{ $minister->avatar }}" alt="{{ $minister->full_name }}">@endif
                        <span class="hm-rank">{{ $minister->rank }}</span>
                    </div>
                </div>
                <div class="col-md-8">
                    <span class="dx-kicker"><span class="dot"></span> Bộ trưởng đương nhiệm</span>
                    <h3 class="hm-name">{{ $minister->full_name }}</h3>
                    <p class="hm-pos">{{ $minister->position }}</p>
                    <dl class="hm-meta">
                        <div><dt>Năm sinh</dt><dd>{{ $minister->year_of_birth }}</dd></div>
                        <div><dt>Dân tộc</dt><dd>{{ $minister->ethnicity }}</dd></div>
                        <div style="grid-column: span 2;"><dt>Quê quán</dt><dd>{{ $minister->hometown }}</dd></div>
                    </dl>
                </div>
            </div>
        </div>
        @endif

        <div class="row g-4 mt-2">
            @foreach($deputyMinisters as $i => $leader)
            <div class="col-sm-6 col-lg-4">
                <div class="dx-card home-dep-card" data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 80 }}">
                    <div class="hdc-photo">
                        @if($leader->avatar)<img src="{{ $leader->avatar }}" alt="{{ $leader->full_name }}">@endif
                        <span class="hdc-rank">{{ $leader->rank }}</span>
                    </div>
                    <div class="hdc-body">
                        <h4>{{ $leader->full_name }}</h4>
                        <p>{{ $leader->position }}</p>
                        <dl>
                            <div><dt>Sinh năm</dt><dd>{{ $leader->year_of_birth }}</dd></div>
                            <div><dt>Quê quán</dt><dd>{{ Str::limit($leader->hometown, 30) }}</dd></div>
                        </dl>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-5" data-aos="fade-up">
            <a href="{{ route('about') }}" class="dx-btn dx-btn-ghost">Xem chi tiết tổ chức <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>

{{-- ============== 4. SERVICES — Same dx-card style ============== --}}
<section class="dx-section">
    <div class="dx-container">
        <div class="dx-head">
            <span class="dx-kicker"><span class="dot"></span> Dịch vụ công</span>
            <h2 class="dx-title">Trực tuyến <span class="grad">24/7</span></h2>
            <p class="dx-lead">Thủ tục hành chính được số hoá toàn diện. Đăng ký, tra cứu, nộp hồ sơ ở mọi nơi mọi lúc.</p>
        </div>

        @php
            $palettes = [
                ['#a8071a', '#7a0712'],
                ['#0d9488', '#0f766e'],
                ['#7c3aed', '#6d28d9'],
                ['#d4a017', '#a37b1a'],
                ['#1e40af', '#1e3a8a'],
                ['#dc2626', '#991b1b'],
            ];
        @endphp

        <div class="row g-4">
            @foreach($services->take(6) as $i => $svc)
                @php($p = $palettes[$i % count($palettes)])
                <div class="col-md-6 col-lg-4">
                    <a class="dx-card home-svc-card" href="{{ $svc->url ?? '#' }}" {!! $svc->url ? 'target="_blank" rel="noopener"' : '' !!}
                       data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 80 }}">
                        <div class="hsc-ico" style="background: linear-gradient(135deg, {{ $p[0] }}, {{ $p[1] }});"><i class="fa-solid fa-{{ $svc->icon ?? 'bolt' }}"></i></div>
                        <h4>{{ $svc->name }}</h4>
                        <p>{{ Str::limit($svc->description ?? '', 110) }}</p>
                        <span class="hsc-link">Truy cập <i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-5" data-aos="fade-up">
            <a href="{{ route('services') }}" class="dx-btn dx-btn-ghost">Xem tất cả dịch vụ <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>

{{-- ============== 5. DEPARTMENTS ============== --}}
<section class="dx-section">
    <div class="dx-container">
        <div class="dx-head">
            <span class="dx-kicker"><span class="dot"></span> Cơ cấu</span>
            <h2 class="dx-title">Các đơn vị <span class="grad">trực thuộc</span></h2>
            <p class="dx-lead">Bộ Công an gồm các Cục, Vụ chuyên trách thực hiện chức năng quản lý nhà nước về an ninh, trật tự.</p>
        </div>

        <div class="row g-3">
            @foreach($departments->take(12) as $i => $d)
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('departments') }}" class="dx-card home-dept-cell" data-aos="zoom-in" data-aos-delay="{{ ($i % 4) * 50 }}">
                    <div class="hdt-ico"><i class="fa-solid fa-{{ $d->icon ?? 'shield-halved' }}"></i></div>
                    <div class="min-w-0">
                        @if($d->short_name ?? null)<span class="hdt-code">{{ $d->short_name }}</span>@endif
                        <div class="hdt-name">{{ Str::limit($d->name, 48) }}</div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============== 6. HOTLINE ============== --}}
<section class="dx-section">
    <div class="dx-container">
        <div class="dx-head">
            <span class="dx-kicker"><span class="dot"></span> Khẩn cấp</span>
            <h2 class="dx-title">Đường dây <span class="grad">nóng 24/7</span></h2>
        </div>

        <div class="row g-3">
            @foreach($hotlines->take(5) as $i => $h)
            <div class="col-md-6 col-lg">
                <a href="tel:{{ $h->phone }}" class="dx-card home-hot-card" data-aos="fade-up" data-aos-delay="{{ ($i % 5) * 60 }}">
                    <div class="hhc-ico"><i class="fa-solid fa-{{ $h->icon ?? 'phone' }}"></i></div>
                    <div class="hhc-num">{{ $h->phone }}</div>
                    <h4>{{ $h->name }}</h4>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============== 7. CTA ============== --}}
<section class="dx-section">
    <div class="dx-container-narrow">
        <div class="dx-card dx-card--pad text-center" style="padding: 4rem 2rem;" data-aos="fade-up">
            <h2 class="dx-title" style="font-size: clamp(1.8rem, 4vw, 2.6rem);">Vì cuộc sống <span class="grad">bình yên</span><br>của Nhân Dân.</h2>
            <p class="dx-lead">Đường dây nóng phục vụ Nhân dân 24/7. Mọi phản ánh, kiến nghị xin gửi qua kênh chính thức của Bộ Công an.</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap mt-4">
                <a href="{{ route('contact') }}" class="dx-btn dx-btn-primary"><i class="fa-solid fa-paper-plane"></i> Gửi phản ánh</a>
                <button type="button" class="dx-btn dx-btn-ghost" data-bs-toggle="modal" data-bs-target="#newsletterModal"><i class="fa-solid fa-envelope-open-text"></i> Đăng ký nhận tin</button>
            </div>
        </div>
    </div>
</section>

{{-- ============== MODALS ============== --}}
<div class="modal fade" id="crimeReportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title d-flex align-items-center gap-2"><i class="fa-solid fa-bullhorn"></i> Tố giác tội phạm</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-warning border-0 mb-4" style="background:#fef3c7;color:#7c2d12;"><i class="fa-solid fa-shield-halved me-2"></i><strong>Cam kết bảo mật:</strong> Thông tin được mã hoá. Có thể tố giác ẩn danh.</div>
                <form action="{{ route('crime-reports.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="anonymous" value="0">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label fw-bold text-uppercase small">Họ và tên</label><input type="text" name="reporter_name" class="form-control form-control-lg"></div>
                        <div class="col-md-6"><label class="form-label fw-bold text-uppercase small">Số điện thoại</label><input type="tel" name="reporter_phone" class="form-control form-control-lg"></div>
                        <div class="col-12"><label class="form-label fw-bold text-uppercase small">Loại tố giác *</label>
                            <select name="type" required class="form-select form-select-lg">
                                <option value="">— Chọn —</option><option value="ma-tuy">Ma tuý</option><option value="trom-cap">Trộm cắp</option><option value="lua-dao">Lừa đảo</option><option value="bao-luc">Bạo lực gia đình</option><option value="khac">Khác</option>
                            </select>
                        </div>
                        <div class="col-12"><label class="form-label fw-bold text-uppercase small">Địa điểm</label><input type="text" name="location" class="form-control form-control-lg"></div>
                        <div class="col-12"><label class="form-label fw-bold text-uppercase small">Mô tả *</label><textarea name="description" required rows="4" class="form-control"></textarea></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer" style="background:#f8fafc;">
                <button type="button" class="btn btn-secondary bs-btn" data-bs-dismiss="modal">Huỷ</button>
                <button type="button" class="btn btn-primary bs-btn" onclick="this.closest('.modal-content').querySelector('form').submit();"><i class="fa-solid fa-paper-plane me-2"></i>Gửi</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="newsletterModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title d-flex align-items-center gap-2"><i class="fa-solid fa-envelope-open-text"></i> Đăng ký nhận tin</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body p-4 text-center">
                <i class="fa-solid fa-paper-plane" style="font-size:48px;color:#a8071a;margin-bottom:1rem;"></i>
                <p style="color:#64748b;">Nhận tin tức, cảnh báo và văn bản mới qua email.</p>
                <form action="{{ route('newsletter.subscribe') }}" method="POST">
                    @csrf
                    <div class="input-group input-group-lg">
                        <input type="email" name="email" required class="form-control" placeholder="email@example.com">
                        <button class="btn btn-primary bs-btn" type="submit">Đăng ký</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 10000;">
    @if(session('success'))<div class="toast align-items-center success" role="alert" data-bs-autoshow="true"><div class="toast-header"><i class="fa-solid fa-circle-check text-success me-2"></i><strong class="me-auto">Thành công</strong><button type="button" class="btn-close ms-2" data-bs-dismiss="toast"></button></div><div class="toast-body">{{ session('success') }}</div></div>@endif
    @if(session('error'))<div class="toast align-items-center" role="alert" data-bs-autoshow="true"><div class="toast-header"><i class="fa-solid fa-circle-exclamation text-danger me-2"></i><strong class="me-auto">Lỗi</strong><button type="button" class="btn-close ms-2" data-bs-dismiss="toast"></button></div><div class="toast-body">{{ session('error') }}</div></div>@endif
</div>

@endsection

@section('extra_js')
<script>
// Mouse-tracked 3D tilt for hero logo
(() => {
    const stage = document.getElementById('heroLogoStage');
    const inner = stage?.querySelector('.hero-logo-inner');
    if (!stage || !inner) return;
    if (!window.matchMedia('(hover: hover)').matches) return;

    let raf = null;
    stage.addEventListener('mousemove', (e) => {
        const r = stage.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width  - 0.5;
        const y = (e.clientY - r.top)  / r.height - 0.5;
        if (raf) cancelAnimationFrame(raf);
        raf = requestAnimationFrame(() => {
            stage.style.setProperty('--tilt-x', (x * 25).toFixed(2) + 'deg');
            stage.style.setProperty('--tilt-y', (-y * 18).toFixed(2) + 'deg');
        });
    });
    stage.addEventListener('mouseleave', () => {
        stage.style.setProperty('--tilt-x', '0deg');
        stage.style.setProperty('--tilt-y', '0deg');
    });
})();
</script>
@endsection
