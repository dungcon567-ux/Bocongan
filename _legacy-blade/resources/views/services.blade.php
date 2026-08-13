@extends('layouts.app')

@section('title', 'Dịch vụ công trực tuyến')

@section('content')

<section class="dx-section" style="padding-top: 5rem; padding-bottom: 3rem;">
    <div class="dx-container">
        <div class="dx-crumb">
            <a href="{{ route('home') }}"><i class="fa-solid fa-house me-1"></i>Trang chủ</a>
            <i class="fa-solid fa-chevron-right sep"></i>
            <span class="dx-grad" style="font-weight: 700;">Dịch vụ công</span>
        </div>
        <div class="dx-head">
            <span class="dx-kicker"><span class="dot"></span> Đề án 06 · Chính phủ số</span>
            <h1 class="dx-title">Dịch vụ công <span class="grad">trực tuyến</span></h1>
            <p class="dx-lead">Thủ tục hành chính được số hoá toàn diện, phục vụ Nhân dân 24/7 trên cổng dịch vụ công và ứng dụng VNeID.</p>
        </div>

        {{-- Stats glass --}}
        <div class="svc-stats" data-aos="fade-up">
            <div class="ss-item">
                <div class="ss-ico"><i class="fa-solid fa-mobile-screen"></i></div>
                <div class="ss-num" data-counter="50000000">0</div>
                <div class="ss-lbl">Tài khoản VNeID</div>
            </div>
            <div class="ss-item">
                <div class="ss-ico"><i class="fa-solid fa-bolt"></i></div>
                <div class="ss-num" data-counter="{{ $services->count() }}">0</div>
                <div class="ss-lbl">Dịch vụ trực tuyến</div>
            </div>
            <div class="ss-item">
                <div class="ss-ico"><i class="fa-solid fa-clock"></i></div>
                <div class="ss-num">24/7</div>
                <div class="ss-lbl">Phục vụ liên tục</div>
            </div>
        </div>
    </div>
</section>

<section class="dx-section" style="padding-top: 0;">
    <div class="dx-container">
        @php
            $palettes = [
                ['from' => '#a8071a', 'to' => '#7a0712', 'shadow' => 'rgba(168,7,26,.4)'],
                ['from' => '#0d9488', 'to' => '#0f766e', 'shadow' => 'rgba(13,148,136,.4)'],
                ['from' => '#7c3aed', 'to' => '#6d28d9', 'shadow' => 'rgba(124,58,237,.4)'],
                ['from' => '#d4a017', 'to' => '#a37b1a', 'shadow' => 'rgba(212,160,23,.4)'],
                ['from' => '#1e40af', 'to' => '#1e3a8a', 'shadow' => 'rgba(30,64,175,.4)'],
                ['from' => '#dc2626', 'to' => '#991b1b', 'shadow' => 'rgba(220,38,38,.4)'],
            ];
        @endphp
        <div class="svc-grid-page">
            @foreach($services as $i => $svc)
                @php($p = $palettes[$i % count($palettes)])
                <a class="svc-card-page" href="{{ $svc->url ?? '#' }}" {!! $svc->url ? 'target="_blank" rel="noopener"' : '' !!}
                   data-aos="fade-up" data-aos-delay="{{ ($i % 4) * 70 }}"
                   style="--svc-from: {{ $p['from'] }}; --svc-to: {{ $p['to'] }}; --svc-shadow: {{ $p['shadow'] }};">
                    <div class="scp-head">
                        <div class="scp-ico"><i class="fa-solid fa-{{ $svc->icon ?? 'bolt' }}"></i></div>
                        <i class="fa-solid fa-arrow-up-right-from-square scp-ext"></i>
                    </div>
                    <h3>{{ $svc->name }}</h3>
                    <p>{{ $svc->description }}</p>
                    <div class="scp-link">Truy cập dịch vụ <i class="fa-solid fa-arrow-right"></i></div>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- 4-step guide --}}
<section class="dx-section">
    <div class="dx-container">
        <div class="dx-head">
            <span class="dx-kicker"><span class="dot"></span> Hướng dẫn</span>
            <h2 class="dx-title">4 bước thực hiện <span class="grad">dịch vụ công</span></h2>
        </div>

        <div class="steps-grid">
            @foreach([
                ['icon'=>'mobile-screen',     'title'=>'Đăng ký VNeID',   'desc'=>'Cài đặt và đăng ký tài khoản định danh điện tử mức độ 2.'],
                ['icon'=>'magnifying-glass',  'title'=>'Chọn dịch vụ',     'desc'=>'Tra cứu và chọn dịch vụ công cần thực hiện trên cổng DVC.'],
                ['icon'=>'pen-to-square',     'title'=>'Khai hồ sơ',       'desc'=>'Điền thông tin và đính kèm tài liệu theo hướng dẫn.'],
                ['icon'=>'circle-check',      'title'=>'Nhận kết quả',     'desc'=>'Theo dõi tiến độ và nhận kết quả tại nhà hoặc trên ứng dụng.'],
            ] as $i => $step)
            <div class="step-card" data-aos="fade-up" data-aos-delay="{{ $i * 120 }}">
                <div class="step-num">{{ $i + 1 }}</div>
                <div class="step-ico"><i class="fa-solid fa-{{ $step['icon'] }}"></i></div>
                <h4>{{ $step['title'] }}</h4>
                <p>{{ $step['desc'] }}</p>
                @if($i < 3)<span class="step-line"></span>@endif
            </div>
            @endforeach
        </div>
    </div>
</section>

<style>
.svc-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 0;
    background: var(--d-glass);
    border: 1px solid var(--d-line);
    border-radius: 22px;
    padding: 2.5rem 2rem;
    backdrop-filter: blur(20px);
    box-shadow: 0 24px 50px -18px rgba(0,0,0,.5);
    margin-top: 2rem;
}
.ss-item { text-align: center; padding: 1rem; position: relative; }
.ss-item + .ss-item::before { content: ''; position: absolute; left: 0; top: 20%; bottom: 20%; width: 1px; background: var(--d-line); }
.ss-ico { width: 48px; height: 48px; margin: 0 auto .8rem; display: grid; place-items: center; background: linear-gradient(135deg, var(--d-red), var(--d-red-dark)); color: var(--d-gold); border-radius: 12px; font-size: 18px; box-shadow: 0 8px 20px -6px rgba(168,7,26,.5); }
.ss-num { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: clamp(2rem, 4vw, 3rem); line-height: 1; background: linear-gradient(135deg, var(--d-gold), var(--d-gold-2)); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; letter-spacing: -0.04em; }
.ss-lbl { color: var(--d-text-mute); font-size: 11px; text-transform: uppercase; letter-spacing: .2em; margin-top: .4rem; font-weight: 600; }

.svc-grid-page { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem; }
.svc-card-page {
    position: relative;
    background: var(--d-glass);
    border: 1px solid var(--d-line);
    border-radius: 18px;
    padding: 1.8rem 1.6rem;
    text-decoration: none; color: inherit;
    transition: transform .45s cubic-bezier(.2,.8,.2,1), box-shadow .45s, border-color .35s, background .35s;
    overflow: hidden; isolation: isolate;
    backdrop-filter: blur(20px);
}
.svc-card-page::before { content: ''; position: absolute; inset: 0; background: conic-gradient(from var(--a, 0deg), transparent, var(--d-gold), var(--d-red), transparent); opacity: 0; transition: opacity .4s; z-index: -1; border-radius: 18px; animation: conicSpinB 4s linear infinite; animation-play-state: paused; }
.svc-card-page:hover::before { opacity: 1; animation-play-state: running; }
.svc-card-page::after { content: ''; position: absolute; inset: 2px; background: rgba(13,25,41,.88); border-radius: 17px; z-index: -1; }
@keyframes conicSpinB { to { --a: 360deg; } }
.svc-card-page:hover { transform: translateY(-10px) rotateX(3deg); box-shadow: 0 30px 60px -20px rgba(0,0,0,.6); border-color: transparent; }
.scp-head { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.2rem; }
.scp-ico { width: 56px; height: 56px; display: grid; place-items: center; background: linear-gradient(135deg, var(--svc-from), var(--svc-to)); color: var(--d-gold); border-radius: 14px; font-size: 22px; box-shadow: 0 12px 24px -8px var(--svc-shadow); transition: transform .5s cubic-bezier(.2,.8,.2,1); }
.svc-card-page:hover .scp-ico { transform: rotateY(360deg) scale(1.05); }
.scp-ext { color: var(--d-text-mute); font-size: 14px; transition: transform .3s, color .3s; }
.svc-card-page:hover .scp-ext { color: var(--d-gold); transform: translateY(-3px) translateX(3px); }
.svc-card-page h3 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 1.1rem; color: #fff; letter-spacing: -0.01em; margin: 0 0 .6rem; line-height: 1.25; }
.svc-card-page p { color: var(--d-text-mute); font-size: 13px; line-height: 1.6; margin: 0 0 1.2rem; }
.scp-link { font-size: 11px; font-weight: 700; color: var(--d-gold); text-transform: uppercase; letter-spacing: .15em; display: flex; align-items: center; gap: .4rem; padding-top: 1rem; border-top: 1px solid var(--d-line); }
.scp-link i { transition: transform .3s; }
.svc-card-page:hover .scp-link i { transform: translateX(5px); }

.steps-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 1.5rem;
    position: relative;
}
.step-card {
    position: relative;
    background: var(--d-glass);
    border: 1px solid var(--d-line);
    border-radius: 16px;
    padding: 2.2rem 1.5rem 1.5rem;
    text-align: center;
    backdrop-filter: blur(20px);
    transition: transform .4s cubic-bezier(.2,.8,.2,1), border-color .3s;
}
.step-card:hover { transform: translateY(-5px); border-color: var(--d-line-hot); }
.step-num { position: absolute; top: -18px; left: 50%; transform: translateX(-50%); width: 40px; height: 40px; background: linear-gradient(135deg, var(--d-gold), var(--d-gold-2)); color: #4a060e; border-radius: 50%; display: grid; place-items: center; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 1.1rem; box-shadow: 0 8px 20px rgba(254,212,42,.4); }
.step-ico { width: 60px; height: 60px; margin: .8rem auto 1.1rem; display: grid; place-items: center; background: linear-gradient(135deg, var(--d-red), var(--d-red-dark)); color: var(--d-gold); border-radius: 14px; font-size: 22px; box-shadow: 0 12px 24px -8px rgba(168,7,26,.5); }
.step-card h4 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 1.05rem; color: #fff; margin: 0 0 .6rem; }
.step-card p { color: var(--d-text-mute); font-size: 13px; line-height: 1.6; margin: 0; }
.step-line { display: none; position: absolute; right: -1rem; top: 50%; width: 1.5rem; height: 1px; background: linear-gradient(90deg, var(--d-gold), transparent); }
@media (min-width: 1024px) { .step-line { display: block; } }
</style>
@endsection
