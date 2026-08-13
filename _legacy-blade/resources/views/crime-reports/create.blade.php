@extends('layouts.app')

@section('title', 'Tố giác tội phạm')
@section('description', 'Tiếp nhận tin báo, tố giác tội phạm và kiến nghị khởi tố từ công dân')

@section('content')

<section class="dx-section" style="padding-top: 5rem; padding-bottom: 3rem;">
    <div class="dx-container">
        <div class="dx-crumb">
            <a href="{{ route('home') }}"><i class="fa-solid fa-house me-1"></i>Trang chủ</a>
            <i class="fa-solid fa-chevron-right sep"></i>
            <span class="dx-grad" style="font-weight: 700;">Tố giác tội phạm</span>
        </div>
        <div class="dx-head">
            <span class="dx-kicker"><span class="dot"></span> Tiếp nhận tin báo từ Nhân dân</span>
            <h1 class="dx-title">Tố giác <span class="grad">tội phạm</span></h1>
            <p class="dx-lead">Cổng tiếp nhận tin báo, tố giác tội phạm và kiến nghị khởi tố. Mọi thông tin được bảo mật.</p>
        </div>
    </div>
</section>

<section class="dx-section" style="padding-top: 0;">
    <div class="dx-container">
        <div class="row g-4">
            <aside class="col-lg-4">
                <div class="dx-card dx-card--pad mb-4" data-aos="fade-up">
                    <div class="cr-h"><i class="fa-solid fa-shield-halved"></i> Cam kết bảo mật</div>
                    <ul class="cr-list">
                        <li><i class="fa-solid fa-check"></i> Mọi thông tin được bảo mật theo quy định</li>
                        <li><i class="fa-solid fa-check"></i> Hỗ trợ tố giác ẩn danh</li>
                        <li><i class="fa-solid fa-check"></i> Phản hồi trong 7 ngày làm việc</li>
                        <li><i class="fa-solid fa-check"></i> Mã hồ sơ để theo dõi tiến độ</li>
                    </ul>
                </div>

                <div class="emergency-panel" data-aos="fade-up" data-aos-delay="100">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <h4>Trường hợp khẩn cấp</h4>
                    <p>Vui lòng gọi ngay <strong>113</strong> để được hỗ trợ kịp thời.</p>
                    <a href="tel:113" class="dx-btn dx-btn-danger" style="padding: .7rem 1.3rem; font-size: 13px;">
                        <i class="fa-solid fa-phone-volume"></i> Gọi 113
                    </a>
                </div>

                <div class="dx-card dx-card--pad mt-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="cr-h"><i class="fa-solid fa-phone"></i> Đường dây nóng khác</div>
                    <ul class="hot-list">
                        <li><span>PCCC</span><strong>114</strong></li>
                        <li><span>An ninh mạng</span><strong>069.2348560</strong></li>
                        <li><span>Bộ Công an</span><strong>069.2342593</strong></li>
                    </ul>
                </div>
            </aside>

            <div class="col-lg-8">
                <div class="dx-card dx-card--pad" style="padding: 2.5rem;" data-aos="fade-up">
                    <span class="dx-kicker"><span class="dot"></span> Mẫu tố giác online</span>
                    <h2 class="dx-title" style="font-size: clamp(1.5rem, 3vw, 2.2rem); margin-top: 1rem;">Cung cấp <span class="grad">thông tin</span></h2>

                    @if($errors->any())
                    <div class="form-alert form-alert-err mt-3"><i class="fa-solid fa-triangle-exclamation"></i> {{ $errors->first() }}</div>
                    @endif

                    <form method="POST" action="{{ route('crime-reports.store') }}" class="cr-form mt-4">
                        @csrf
                        <label class="anon-toggle">
                            <input type="checkbox" name="anonymous" value="1" onchange="document.getElementById('reporter-fields').style.display=this.checked?'none':'block'">
                            <div>
                                <div class="anon-title">Tố giác ẩn danh</div>
                                <div class="anon-sub">Không lưu thông tin người tố giác. Sẽ không nhận được phản hồi cá nhân.</div>
                            </div>
                        </label>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="dx-label">Loại vụ việc *</label>
                                <select name="category" required class="dx-select">
                                    @foreach(\App\Models\CrimeReport::CATEGORIES as $k => $v)
                                        <option value="{{ $k }}" {{ old('category') === $k ? 'selected' : '' }}>{{ $v }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="dx-label">Thời gian xảy ra</label>
                                <input type="datetime-local" name="happened_at" value="{{ old('happened_at') }}" class="dx-input">
                            </div>
                            <div class="col-12">
                                <label class="dx-label">Tiêu đề tố giác *</label>
                                <input name="subject" value="{{ old('subject') }}" required maxlength="200" class="dx-input" placeholder="Tóm tắt sự việc trong 1 dòng...">
                            </div>
                            <div class="col-12">
                                <label class="dx-label">Địa điểm xảy ra</label>
                                <input name="location" value="{{ old('location') }}" maxlength="255" class="dx-input" placeholder="VD: Số 12 đường ABC, phường XYZ, quận 1, TP.HCM">
                            </div>
                            <div class="col-12">
                                <label class="dx-label">Nội dung chi tiết *</label>
                                <textarea name="content" rows="7" required maxlength="5000" class="dx-textarea" style="resize: vertical;" placeholder="Mô tả cụ thể: Đối tượng (đặc điểm nhận dạng), hành vi, hậu quả, chứng cứ nếu có...">{{ old('content') }}</textarea>
                                <p style="color: var(--d-text-mute); font-size: 12px; margin: .5rem 0 0;">Càng chi tiết càng tốt. Tối đa 5000 ký tự.</p>
                            </div>
                        </div>

                        <div id="reporter-fields" class="reporter-block">
                            <h3><i class="fa-solid fa-user"></i> Thông tin người tố giác</h3>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="dx-label">Họ và tên</label>
                                    <input name="reporter_name" value="{{ old('reporter_name') }}" maxlength="120" class="dx-input">
                                </div>
                                <div class="col-md-6">
                                    <label class="dx-label">Số điện thoại</label>
                                    <input name="reporter_phone" value="{{ old('reporter_phone') }}" maxlength="30" class="dx-input">
                                </div>
                                <div class="col-md-6">
                                    <label class="dx-label">Email</label>
                                    <input type="email" name="reporter_email" value="{{ old('reporter_email') }}" maxlength="160" class="dx-input">
                                </div>
                                <div class="col-md-6">
                                    <label class="dx-label">Địa chỉ</label>
                                    <input name="reporter_address" value="{{ old('reporter_address') }}" maxlength="255" class="dx-input">
                                </div>
                            </div>
                        </div>

                        <div class="cr-actions">
                            <button type="submit" class="dx-btn dx-btn-primary"><i class="fa-solid fa-paper-plane"></i> Gửi tin báo</button>
                            <a href="{{ route('home') }}" class="dx-btn dx-btn-ghost">Huỷ</a>
                        </div>

                        <p class="cr-disclaimer"><i class="fa-solid fa-circle-info"></i> Bằng việc gửi tin báo, bạn xác nhận thông tin cung cấp là đúng sự thật. Cố ý cung cấp thông tin sai sự thật có thể bị xử lý theo quy định của pháp luật.</p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.cr-h { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; color: #fff; padding-bottom: .8rem; border-bottom: 1px solid var(--d-line); margin-bottom: 1rem; display: flex; align-items: center; gap: .6rem; }
.cr-h i { color: var(--d-gold); }
.cr-list { list-style: none; padding: 0; margin: 0; }
.cr-list li { display: flex; gap: .65rem; padding: .55rem 0; color: var(--d-text); font-size: 13.5px; line-height: 1.55; }
.cr-list li i { color: #4ade80; margin-top: .35rem; flex-shrink: 0; font-size: 11px; }
.hot-list { list-style: none; padding: 0; margin: 0; }
.hot-list li { display: flex; justify-content: space-between; align-items: center; padding: .65rem 0; border-bottom: 1px solid var(--d-line); font-size: 13px; }
.hot-list li:last-child { border-bottom: 0; }
.hot-list li span { color: var(--d-text-mute); }
.hot-list li strong { font-family: 'JetBrains Mono', monospace; color: var(--d-gold); letter-spacing: .03em; }

.emergency-panel { background: linear-gradient(135deg, rgba(168,7,26,.18), rgba(74,6,14,.3)); border: 1px solid rgba(220,38,38,.4); border-radius: 16px; padding: 1.6rem; backdrop-filter: blur(20px); }
.emergency-panel i.fa-triangle-exclamation { color: #fca5a5; font-size: 1.5rem; margin-bottom: .8rem; }
.emergency-panel h4 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; color: #fff; margin: 0 0 .5rem; }
.emergency-panel p { color: var(--d-text); font-size: 13.5px; margin: 0 0 1rem; }
.emergency-panel strong { color: var(--d-gold); }

.anon-toggle { display: flex; gap: 1rem; align-items: flex-start; padding: 1.2rem; background: rgba(254,212,42,.04); border: 2px dashed rgba(254,212,42,.3); border-radius: 12px; cursor: pointer; transition: all .25s; margin-bottom: 1.5rem; }
.anon-toggle:hover { background: rgba(254,212,42,.08); border-color: var(--d-line-hot); }
.anon-toggle input { width: 20px; height: 20px; accent-color: var(--d-gold); margin-top: 2px; flex-shrink: 0; }
.anon-title { color: #fff; font-weight: 700; font-size: 14px; }
.anon-sub { color: var(--d-text-mute); font-size: 12.5px; margin-top: .25rem; line-height: 1.45; }

.reporter-block { margin: 2rem 0 1rem; padding-top: 1.5rem; border-top: 1px solid var(--d-line); }
.reporter-block h3 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; color: #fff; font-size: 1rem; margin-bottom: 1rem; display: flex; align-items: center; gap: .55rem; }
.reporter-block h3 i { color: var(--d-gold); font-size: 14px; }

.cr-actions { margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--d-line); display: flex; flex-wrap: wrap; gap: .8rem; }
.cr-disclaimer { color: var(--d-text-mute); font-size: 12px; line-height: 1.6; margin: 1.2rem 0 0; }
.cr-disclaimer i { color: var(--d-gold); margin-right: .3rem; }
</style>
@endsection
