@extends('layouts.app')

@section('title', $report ? 'Đã tiếp nhận tố giác' : 'Tra cứu hồ sơ')

@section('content')
<section class="dx-section" style="padding-top: 6rem; min-height: 80vh; display: flex; align-items: center;">
    <div class="dx-container-narrow w-100">
        <div class="dx-card dx-card--pad text-center" style="padding: 4rem 2.5rem;" data-aos="zoom-in">
            @if($report)
                <div class="success-orb"><i class="fa-solid fa-check"></i></div>
                <h1 class="dx-title" style="font-size: clamp(1.8rem, 4vw, 2.6rem); margin-bottom: .8rem;">Đã <span class="grad">tiếp nhận</span> tin báo</h1>
                <p style="color: var(--d-text-mute); line-height: 1.7; margin: 0 auto 2rem; max-width: 480px;">Cảm ơn bạn đã cung cấp thông tin. Lực lượng Công an sẽ xem xét và xử lý tin báo của bạn theo quy định.</p>

                <div class="case-no-box">
                    <div class="cnb-label">Mã hồ sơ của bạn</div>
                    <div class="cnb-code">{{ $report->case_no }}</div>
                    <div class="cnb-meta">Trạng thái: <strong>{{ $report->status_label }}</strong></div>
                    <div class="cnb-hint">Vui lòng lưu lại mã này để theo dõi tiến độ xử lý.</div>
                </div>
            @else
                <div class="warn-orb"><i class="fa-solid fa-circle-question"></i></div>
                <h1 class="dx-title" style="font-size: clamp(1.8rem, 4vw, 2.6rem); margin-bottom: .8rem;">Không tìm thấy <span class="grad">mã hồ sơ</span></h1>
                <p style="color: var(--d-text-mute); line-height: 1.7; margin: 0 auto 2rem; max-width: 480px;">Mã hồ sơ không tồn tại hoặc đã hết hiệu lực truy vấn. Vui lòng kiểm tra lại mã hoặc liên hệ <strong style="color: var(--d-gold); font-family: 'JetBrains Mono', monospace;">069.2342593</strong>.</p>
            @endif

            <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
                <a href="{{ route('home') }}" class="dx-btn dx-btn-primary"><i class="fa-solid fa-house"></i> Về trang chủ</a>
                <a href="{{ route('crime-reports.create') }}" class="dx-btn dx-btn-ghost"><i class="fa-solid fa-plus"></i> Gửi tin báo {{ $report ? 'khác' : 'mới' }}</a>
            </div>
        </div>
    </div>
</section>

<style>
.success-orb, .warn-orb { width: 96px; height: 96px; margin: 0 auto 2rem; display: grid; place-items: center; border-radius: 50%; font-size: 2.4rem; box-shadow: 0 20px 50px rgba(0,0,0,.4); animation: orbIn .9s cubic-bezier(.2,.8,.2,1) both; position: relative; }
.success-orb { background: linear-gradient(135deg, rgba(34,197,94,.25), rgba(22,163,74,.15)); color: #4ade80; border: 2px solid rgba(34,197,94,.4); }
.success-orb::before { content: ''; position: absolute; inset: -8px; border-radius: 50%; border: 2px solid rgba(34,197,94,.2); animation: orbRing 2.5s ease-out infinite; }
.warn-orb { background: linear-gradient(135deg, rgba(254,212,42,.25), rgba(212,160,23,.15)); color: var(--d-gold); border: 2px solid var(--d-line-hot); }
@keyframes orbIn { from { transform: scale(.5); opacity: 0; } to { transform: scale(1); opacity: 1; } }
@keyframes orbRing { 0% { transform: scale(.95); opacity: 1; } 100% { transform: scale(1.4); opacity: 0; } }

.case-no-box { background: linear-gradient(135deg, rgba(168,7,26,.18), rgba(74,6,14,.3)); border: 1px solid var(--d-line-hot); border-radius: 16px; padding: 1.8rem; margin: 2rem auto; max-width: 420px; backdrop-filter: blur(20px); }
.cnb-label { font-size: 10px; color: var(--d-gold); font-weight: 800; letter-spacing: .25em; text-transform: uppercase; margin-bottom: .8rem; }
.cnb-code { font-family: 'JetBrains Mono', monospace; font-size: 1.8rem; font-weight: 700; color: #fff; letter-spacing: .15em; margin-bottom: .8rem; word-break: break-all; }
.cnb-meta { font-size: 12px; color: var(--d-text); margin-bottom: .5rem; }
.cnb-meta strong { color: var(--d-gold); }
.cnb-hint { font-size: 11px; color: var(--d-text-mute); line-height: 1.5; }
</style>
@endsection
