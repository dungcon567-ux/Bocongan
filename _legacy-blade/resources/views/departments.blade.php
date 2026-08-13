@extends('layouts.app')

@section('title', 'Đơn vị trực thuộc')

@section('content')

<section class="dx-section" style="padding-top: 5rem; padding-bottom: 3rem;">
    <div class="dx-container">
        <div class="dx-crumb">
            <a href="{{ route('home') }}"><i class="fa-solid fa-house me-1"></i>Trang chủ</a>
            <i class="fa-solid fa-chevron-right sep"></i>
            <span class="dx-grad" style="font-weight: 700;">Đơn vị trực thuộc</span>
        </div>
        <div class="dx-head">
            <span class="dx-kicker"><span class="dot"></span> Cơ cấu tổ chức</span>
            <h1 class="dx-title">Các đơn vị <span class="grad">trực thuộc</span></h1>
            <p class="dx-lead">Tổ chức và chức năng các Cục, Vụ thuộc Bộ Công an theo Nghị định 02/2025/NĐ-CP.</p>
        </div>

        <div class="legal-callout" data-aos="fade-up">
            <i class="fa-solid fa-gavel"></i>
            <div>
                <strong>Nghị định số 02/2025/NĐ-CP</strong> ngày 18/02/2025 của Chính phủ quy định chức năng, nhiệm vụ, quyền hạn và cơ cấu tổ chức của Bộ Công an — hiệu lực từ <strong>01/3/2025</strong>. Lực lượng Công an địa phương tổ chức theo <strong>02 cấp</strong>: cấp tỉnh và cấp xã.
            </div>
        </div>
    </div>
</section>

<section class="dx-section" style="padding-top: 0;">
    <div class="dx-container">
        <div class="dept-page-grid">
            @foreach($departments as $i => $d)
            <article class="dept-page-card" data-aos="fade-up" data-aos-delay="{{ ($i % 4) * 60 }}">
                <div class="dpc-head">
                    <div class="dpc-ico"><i class="fa-solid fa-{{ $d->icon ?? 'building-shield' }}"></i></div>
                    @if($d->short_name)<span class="dpc-code">{{ $d->short_name }}</span>@endif
                </div>
                <h4 class="dpc-name">{{ $d->name }}</h4>
                @if($d->description)
                <p class="dpc-desc">{{ $d->description }}</p>
                @endif
            </article>
            @endforeach
        </div>
    </div>
</section>

<style>
.legal-callout {
    background: rgba(254,212,42,.05);
    border: 1px solid var(--d-line-hot);
    border-radius: 16px;
    padding: 1.5rem 1.8rem;
    margin-top: 2rem;
    display: flex; gap: 1rem; align-items: flex-start;
    backdrop-filter: blur(10px);
    color: var(--d-text);
    line-height: 1.65;
    font-size: 14px;
}
.legal-callout i.fa-gavel { color: var(--d-gold); font-size: 1.4rem; flex-shrink: 0; margin-top: .25rem; }
.legal-callout strong { color: var(--d-gold); }

.dept-page-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1.25rem; }
.dept-page-card {
    background: var(--d-glass);
    border: 1px solid var(--d-line);
    border-radius: 16px;
    padding: 1.6rem 1.5rem;
    backdrop-filter: blur(20px);
    transition: transform .45s cubic-bezier(.2,.8,.2,1), border-color .35s, box-shadow .45s;
    position: relative; overflow: hidden;
    isolation: isolate;
}
.dept-page-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 2px; background: linear-gradient(90deg, var(--d-red), var(--d-gold), var(--d-red)); background-size: 200% 100%; transform: scaleX(0); transform-origin: left; transition: transform .6s cubic-bezier(.2,.8,.2,1); animation: progressShineCard 3s linear infinite; }
@keyframes progressShineCard { to { background-position: 200% 0; } }
.dept-page-card:hover { transform: translateY(-6px); border-color: var(--d-line-hot); box-shadow: 0 24px 50px -16px rgba(0,0,0,.55); }
.dept-page-card:hover::before { transform: scaleX(1); }
.dpc-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.2rem; }
.dpc-ico { width: 48px; height: 48px; display: grid; place-items: center; background: linear-gradient(135deg, var(--d-red), var(--d-red-dark)); color: var(--d-gold); border-radius: 12px; font-size: 18px; box-shadow: 0 10px 22px -8px rgba(168,7,26,.5); transition: transform .45s cubic-bezier(.2,.8,.2,1); }
.dept-page-card:hover .dpc-ico { transform: rotate(-8deg) scale(1.08); }
.dpc-code { font-size: 10px; font-weight: 800; color: var(--d-gold); letter-spacing: .2em; padding: .35rem .7rem; background: rgba(254,212,42,.1); border: 1px solid var(--d-line-hot); border-radius: 999px; }
.dpc-name { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 14.5px; color: #fff; line-height: 1.35; min-height: 2.7em; margin: 0; transition: color .25s; }
.dept-page-card:hover .dpc-name { color: var(--d-gold); }
.dpc-desc { font-size: 12px; color: var(--d-text-mute); line-height: 1.55; margin: 1rem 0 0; padding-top: 1rem; border-top: 1px solid var(--d-line); display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
</style>
@endsection
