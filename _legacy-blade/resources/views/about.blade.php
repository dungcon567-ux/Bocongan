@extends('layouts.app')

@section('title', 'Giới thiệu Bộ Công an')

@section('content')

<section class="dx-section" style="padding-top: 5rem; padding-bottom: 3rem;">
    <div class="dx-container">
        <div class="dx-crumb">
            <a href="{{ route('home') }}"><i class="fa-solid fa-house me-1"></i>Trang chủ</a>
            <i class="fa-solid fa-chevron-right sep"></i>
            <span class="dx-grad" style="font-weight: 700;">Giới thiệu</span>
        </div>
        <div class="dx-head">
            <span class="dx-kicker"><span class="dot"></span> Tổ chức · Lãnh đạo</span>
            <h1 class="dx-title">Giới thiệu <span class="grad">Bộ Công an</span></h1>
            <p class="dx-lead">Lực lượng vũ trang nhân dân, làm nòng cốt trong sự nghiệp bảo vệ an ninh quốc gia, bảo đảm trật tự an toàn xã hội.</p>
        </div>
    </div>
</section>

<section class="dx-section" style="padding-top: 0;">
    <div class="dx-container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-7" data-aos="fade-right">
                <div class="dx-card dx-card--pad" style="padding: 2.5rem;">
                    <span class="dx-kicker"><span class="dot"></span> Vị trí · Chức năng</span>
                    <h2 class="dx-title" style="font-size: clamp(1.5rem, 3vw, 2.2rem); margin-top: 1rem;">Lực lượng vũ trang <span class="grad">trọng yếu</span></h2>
                    <div class="prose-vn">
                        <p>Công an nhân dân Việt Nam là lực lượng vũ trang nhân dân, làm nòng cốt trong sự nghiệp bảo vệ an ninh quốc gia, bảo đảm trật tự an toàn xã hội, đấu tranh phòng, chống tội phạm và vi phạm pháp luật.</p>
                        <p>Bộ Công an là cơ quan của Chính phủ thực hiện chức năng quản lý nhà nước về bảo vệ an ninh quốc gia, bảo đảm trật tự an toàn xã hội; phòng cháy, chữa cháy và cứu nạn, cứu hộ; thi hành án hình sự và hỗ trợ tư pháp; quản lý nhà nước các dịch vụ công thuộc phạm vi quản lý của Bộ.</p>
                        <blockquote>Sáu điều Bác Hồ dạy Công an nhân dân — kim chỉ nam soi sáng cho mọi cán bộ, chiến sĩ trong sự nghiệp bảo vệ Tổ quốc và phục vụ Nhân dân.</blockquote>
                    </div>
                </div>
            </div>

            <div class="col-lg-5" data-aos="fade-left">
                <div class="bac-card">
                    <span class="dx-kicker"><span class="dot"></span> 6 điều Bác Hồ dạy CAND</span>
                    <h3>Tư cách người <span class="dx-grad">Công an cách mệnh</span></h3>
                    <ol class="bac-list">
                        @foreach([
                            ['Đối với <strong>tự mình</strong>, phải cần, kiệm, liêm, chính.'],
                            ['Đối với <strong>đồng sự</strong>, phải thân ái, giúp đỡ.'],
                            ['Đối với <strong>Chính phủ</strong>, phải tuyệt đối trung thành.'],
                            ['Đối với <strong>nhân dân</strong>, phải kính trọng, lễ phép.'],
                            ['Đối với <strong>công việc</strong>, phải tận tụy.'],
                            ['Đối với <strong>địch</strong>, phải cương quyết, khôn khéo.'],
                        ] as $i => $row)
                        <li>
                            <span class="num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="txt">{!! $row[0] !!}</span>
                        </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </div>
</section>

@if($minister)
<section class="dx-section">
    <div class="dx-container">
        <div class="dx-head">
            <span class="dx-kicker"><span class="dot"></span> Người đứng đầu</span>
            <h2 class="dx-title">Bộ trưởng <span class="grad">Bộ Công an</span></h2>
        </div>

        <div class="minister-spotlight" data-aos="fade-up">
            <div class="ms-photo">
                @if($minister->avatar)
                    <img src="{{ $minister->avatar }}" alt="{{ $minister->full_name }}">
                @endif
                <span class="ms-rank">{{ $minister->rank }}</span>
            </div>
            <div class="ms-body">
                <span class="dx-kicker"><span class="dot"></span> Đương nhiệm · Nhiệm kỳ 2026—2031</span>
                <h3>{{ $minister->full_name }}</h3>
                <p class="ms-pos">{{ $minister->position }}</p>
                <dl class="ms-meta">
                    <div class="ms-item"><dt>Năm sinh</dt><dd>{{ $minister->year_of_birth }}</dd></div>
                    <div class="ms-item"><dt>Dân tộc</dt><dd>{{ $minister->ethnicity }}</dd></div>
                    <div class="ms-item" style="grid-column: span 2;"><dt>Quê quán</dt><dd>{{ $minister->hometown }}</dd></div>
                    <div class="ms-item" style="grid-column: span 2;"><dt>Đảng</dt><dd>{{ $minister->party_position }}</dd></div>
                </dl>
                @if($minister->biography)
                <p class="ms-bio">{{ $minister->biography }}</p>
                @endif
            </div>
        </div>
    </div>
</section>
@endif

<section class="dx-section">
    <div class="dx-container">
        <div class="dx-head">
            <span class="dx-kicker"><span class="dot"></span> Tập thể lãnh đạo</span>
            <h2 class="dx-title">Các Thứ trưởng <span class="grad">Bộ Công an</span></h2>
        </div>

        <div class="dep-grid">
            @foreach($deputyMinisters as $i => $leader)
            <article class="dep-card" data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 100 }}">
                <div class="dep-photo">
                    @if($leader->avatar)
                        <img src="{{ $leader->avatar }}" alt="{{ $leader->full_name }}">
                    @else
                        <div class="dep-photo-fallback"><i class="fa-solid fa-user-shield"></i></div>
                    @endif
                    <span class="dep-rank">{{ $leader->rank }}</span>
                </div>
                <div class="dep-body">
                    <h3>{{ $leader->full_name }}</h3>
                    <p class="dep-pos">{{ $leader->position }}</p>
                    <dl>
                        <div><dt>Sinh năm</dt><dd>{{ $leader->year_of_birth }}</dd></div>
                        <div><dt>Quê quán</dt><dd>{{ $leader->hometown }}</dd></div>
                        <div><dt>Đảng</dt><dd>{{ $leader->party_position }}</dd></div>
                    </dl>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>

<section class="dx-section">
    <div class="dx-container">
        <div class="dx-head">
            <span class="dx-kicker"><span class="dot"></span> Cơ cấu tổ chức</span>
            <h2 class="dx-title">{{ count($departments) }} đơn vị <span class="grad">trực thuộc</span></h2>
            <p class="dx-lead">Theo Nghị định số 02/2025/NĐ-CP của Chính phủ về cơ cấu tổ chức Bộ Công an.</p>
        </div>

        <div class="dx-org">
            @foreach($departments as $i => $d)
            <a class="dx-org-cell" href="{{ route('departments') }}" data-aos="zoom-in" data-aos-delay="{{ ($i % 6) * 40 }}">
                <div class="oc-ico"><i class="fa-solid fa-{{ $d->icon ?? 'building-shield' }}"></i></div>
                <div class="min-w-0">
                    @if($d->short_name)<span class="oc-code">{{ $d->short_name }}</span>@endif
                    <h4>{{ $d->name }}</h4>
                </div>
            </a>
            @endforeach
        </div>

        <div class="text-center mt-5" data-aos="fade-up">
            <a href="{{ route('departments') }}" class="dx-btn dx-btn-primary"><i class="fa-solid fa-arrow-right"></i> Chi tiết các đơn vị</a>
        </div>
    </div>
</section>

<style>
.bac-card { background: linear-gradient(135deg, rgba(122,7,18,.55), rgba(74,6,14,.65)); border: 1px solid rgba(254,212,42,.25); border-radius: 18px; padding: 2.5rem; backdrop-filter: blur(20px); box-shadow: 0 24px 50px -18px rgba(0,0,0,.55); height: 100%; position: relative; overflow: hidden; }
.bac-card::before { content: ''; position: absolute; inset: 0; background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='60' height='60'><path d='M30 6 L35 24 L54 24 L39 36 L44 54 L30 42 L16 54 L21 36 L6 24 L25 24 Z' fill='%23fed42a' opacity='.04'/></svg>"); background-size: 80px 80px; pointer-events: none; }
.bac-card h3 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 1.5rem; color: #fff; letter-spacing: -0.02em; margin: 1rem 0 1.5rem; position: relative; }
.bac-list { list-style: none; padding: 0; margin: 0; position: relative; }
.bac-list li { display: flex; gap: 1rem; align-items: flex-start; padding: .65rem 0; border-bottom: 1px solid rgba(254,212,42,.12); }
.bac-list li:last-child { border-bottom: 0; }
.bac-list .num { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 1.4rem; line-height: 1; color: var(--d-gold); letter-spacing: -0.03em; width: 32px; flex-shrink: 0; }
.bac-list .txt { color: #e2e8f0; font-size: 14px; line-height: 1.6; }
.bac-list .txt strong { color: var(--d-gold); }

/* Minister spotlight */
.minister-spotlight { display: grid; grid-template-columns: 1fr 1.6fr; gap: 2.5rem; background: var(--d-glass); border: 1px solid var(--d-line); border-radius: 22px; padding: 2.5rem; backdrop-filter: blur(20px); box-shadow: 0 30px 70px -22px rgba(0,0,0,.5); position: relative; overflow: hidden; }
.minister-spotlight::before { content: ''; position: absolute; inset: 0; background: radial-gradient(circle at 85% 15%, rgba(254,212,42,.1), transparent 50%), radial-gradient(circle at 15% 85%, rgba(168,7,26,.15), transparent 50%); pointer-events: none; }
@media (max-width: 768px) { .minister-spotlight { grid-template-columns: 1fr; padding: 1.5rem; gap: 1.5rem; } }
.ms-photo { position: relative; aspect-ratio: 3 / 4; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,.5), 0 0 0 2px rgba(254,212,42,.3); z-index: 1; }
.ms-photo img { width: 100%; height: 100%; object-fit: cover; object-position: top center; transition: transform 1.2s; }
.minister-spotlight:hover .ms-photo img { transform: scale(1.05); }
.ms-rank { position: absolute; top: 1rem; left: 1rem; padding: .35rem .8rem; background: linear-gradient(180deg, var(--d-gold), var(--d-gold-2)); color: #4a060e; font-size: 10px; font-weight: 800; letter-spacing: .2em; text-transform: uppercase; border-radius: 999px; box-shadow: 0 6px 14px rgba(0,0,0,.4); }
.ms-body { position: relative; z-index: 1; display: flex; flex-direction: column; justify-content: center; }
.ms-body h3 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: clamp(1.8rem, 4vw, 2.6rem); line-height: 1.05; letter-spacing: -0.025em; color: #fff; margin: 1rem 0 .4rem; }
.ms-pos { color: var(--d-gold); font-weight: 600; margin: 0 0 1.5rem; }
.ms-meta { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin: 0 0 1.5rem; }
.ms-item { background: rgba(255,255,255,.05); border: 1px solid var(--d-line); border-radius: 12px; padding: 1rem; backdrop-filter: blur(10px); }
.ms-item dt { font-size: 10px; color: rgba(254,212,42,.85); text-transform: uppercase; letter-spacing: .2em; margin-bottom: .35rem; }
.ms-item dd { margin: 0; font-weight: 600; font-size: 13.5px; color: #fff; line-height: 1.45; }
.ms-bio { color: var(--d-text); line-height: 1.7; font-size: 14px; padding-left: 1rem; border-left: 3px solid var(--d-gold); }

/* Deputy grid */
.dep-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(290px, 1fr)); gap: 1.5rem; }
.dep-card { background: var(--d-glass); border: 1px solid var(--d-line); border-radius: 18px; overflow: hidden; backdrop-filter: blur(20px); transition: transform .45s cubic-bezier(.2,.8,.2,1), border-color .35s, box-shadow .45s; }
.dep-card:hover { transform: translateY(-6px); border-color: var(--d-line-hot); box-shadow: 0 24px 50px -18px rgba(0,0,0,.55); }
.dep-photo { position: relative; aspect-ratio: 4 / 3; overflow: hidden; background: linear-gradient(135deg, #0d1929, #1e3a8a); }
.dep-photo img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: top center; transition: transform 1.1s; }
.dep-card:hover .dep-photo img { transform: scale(1.08); }
.dep-photo-fallback { position: absolute; inset: 0; display: grid; place-items: center; color: rgba(254,212,42,.4); font-size: 4rem; }
.dep-rank { position: absolute; top: .75rem; left: .75rem; padding: .3rem .7rem; background: linear-gradient(180deg, var(--d-gold), var(--d-gold-2)); color: #4a060e; font-size: 10px; font-weight: 800; letter-spacing: .2em; text-transform: uppercase; border-radius: 999px; box-shadow: 0 6px 14px rgba(0,0,0,.45); }
.dep-body { padding: 1.4rem; }
.dep-body h3 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 1.15rem; letter-spacing: -0.015em; line-height: 1.2; color: #fff; margin: 0 0 .4rem; }
.dep-pos { color: var(--d-gold); font-size: 11.5px; text-transform: uppercase; letter-spacing: .15em; font-weight: 600; margin: 0 0 1rem; }
.dep-body dl { margin: 0; }
.dep-body dl > div { display: flex; gap: .6rem; padding: .35rem 0; border-top: 1px solid var(--d-line); font-size: 12px; line-height: 1.4; }
.dep-body dl > div:first-of-type { border-top: 0; }
.dep-body dl dt { color: rgba(254,212,42,.7); flex-shrink: 0; min-width: 70px; font-weight: 600; }
.dep-body dl dd { color: var(--d-text); margin: 0; }

/* Org cells */
.dx-org { display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 1rem; }
.dx-org-cell { display: flex; align-items: flex-start; gap: .9rem; padding: 1.2rem 1.1rem; background: var(--d-glass); border: 1px solid var(--d-line); border-radius: 12px; text-decoration: none; color: inherit; transition: transform .35s, border-color .3s, background .3s; backdrop-filter: blur(20px); }
.dx-org-cell:hover { transform: translateY(-4px); border-color: var(--d-line-hot); background: var(--d-glass-2); }
.oc-ico { width: 40px; height: 40px; display: grid; place-items: center; background: linear-gradient(135deg, var(--d-red), var(--d-red-dark)); color: var(--d-gold); border-radius: 10px; font-size: 14px; flex-shrink: 0; box-shadow: 0 6px 14px rgba(168,7,26,.35); transition: transform .35s; }
.dx-org-cell:hover .oc-ico { transform: rotate(-8deg) scale(1.06); }
.oc-code { font-size: 10px; font-weight: 700; color: var(--d-gold); letter-spacing: .15em; }
.dx-org-cell h4 { font-weight: 600; font-size: 12.5px; line-height: 1.3; color: #fff; margin: 4px 0 0; }
</style>
@endsection
