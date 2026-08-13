@extends('layouts.app')

@section('title', 'Liên hệ')

@section('content')

<section class="dx-section" style="padding-top: 5rem; padding-bottom: 3rem;">
    <div class="dx-container">
        <div class="dx-crumb">
            <a href="{{ route('home') }}"><i class="fa-solid fa-house me-1"></i>Trang chủ</a>
            <i class="fa-solid fa-chevron-right sep"></i>
            <span class="dx-grad" style="font-weight: 700;">Liên hệ</span>
        </div>
        <div class="dx-head">
            <span class="dx-kicker"><span class="dot"></span> Đường dây nóng · Góp ý</span>
            <h1 class="dx-title">Liên hệ &amp; <span class="grad">Phản ánh</span></h1>
            <p class="dx-lead">Cổng thông tin điện tử Bộ Công an lắng nghe và tiếp nhận mọi ý kiến phản ánh, kiến nghị của tổ chức và công dân về công tác bảo đảm an ninh, trật tự.</p>
        </div>
    </div>
</section>

<section class="dx-section" style="padding-top: 0;">
    <div class="dx-container">
        <h2 class="dx-title text-center" style="font-size: 1.6rem; margin-bottom: 2rem;">Đường dây <span class="grad">khẩn cấp 24/7</span></h2>
        <div class="hot-grid">
            @foreach($hotlines as $i => $h)
            <a href="tel:{{ preg_replace('/[^0-9]/', '', $h->phone) }}" class="hot-tile" data-aos="fade-up" data-aos-delay="{{ ($i % 5) * 80 }}">
                <div class="ht-ico"><i class="fa-solid fa-{{ $h->icon }}"></i></div>
                <div class="ht-num">{{ $h->phone }}</div>
                <h4>{{ $h->name }}</h4>
                <p>{{ Str::limit($h->description, 70) }}</p>
            </a>
            @endforeach
        </div>
    </div>
</section>

<section class="dx-section">
    <div class="dx-container">
        <div class="row g-4">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="dx-card dx-card--pad" style="padding: 2rem;">
                    <span class="dx-kicker"><span class="dot"></span> Thông tin</span>
                    <h2 class="dx-title" style="font-size: clamp(1.4rem, 3vw, 2rem); margin-top: 1rem;">Trụ sở <span class="grad">Bộ Công an</span></h2>

                    <div class="info-list">
                        <div class="info-item">
                            <div class="ii-ico"><i class="fa-solid fa-location-dot"></i></div>
                            <div>
                                <div class="ii-lbl">Địa chỉ</div>
                                <div class="ii-val">{{ $globalSettings['address'] ?? '44 Yết Kiêu, Cửa Nam, Hà Nội' }}</div>
                                <div class="ii-sub">{{ $globalSettings['address_alt'] ?? '96 Nguyễn Du, Hà Nội' }}</div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="ii-ico"><i class="fa-solid fa-envelope"></i></div>
                            <div>
                                <div class="ii-lbl">Email</div>
                                <a class="ii-val ii-link" href="mailto:{{ $globalSettings['email'] ?? '' }}">{{ $globalSettings['email'] ?? 'bandoc@mps.gov.vn' }}</a>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="ii-ico"><i class="fa-solid fa-globe"></i></div>
                            <div>
                                <div class="ii-lbl">Website chính thức</div>
                                <div class="ii-val">bocongan.gov.vn · mps.gov.vn</div>
                            </div>
                        </div>
                    </div>

                    <div class="map-frame">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3724.6!2d105.8388!3d21.0211!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2sB%E1%BB%99%20C%C3%B4ng%20an!5e0!3m2!1svi!2s!4v1700000000000" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>

            <div class="col-lg-7" data-aos="fade-left">
                <div class="dx-card dx-card--pad" style="padding: 2.5rem;">
                    <span class="dx-kicker"><span class="dot"></span> Phản ánh</span>
                    <h2 class="dx-title" style="font-size: clamp(1.4rem, 3vw, 2rem); margin-top: 1rem;">Gửi <span class="grad">ý kiến phản ánh</span></h2>
                    <p style="color: var(--d-text-mute); font-size: 14px; margin-bottom: 1.5rem;">Vui lòng cung cấp thông tin chính xác để chúng tôi xử lý nhanh nhất.</p>

                    @if(session('contact_success'))
                    <div class="form-alert form-alert-ok"><i class="fa-solid fa-circle-check"></i> {{ session('contact_success') }}</div>
                    @endif

                    @if($errors->any())
                    <div class="form-alert form-alert-err"><i class="fa-solid fa-triangle-exclamation"></i> {{ $errors->first() }}</div>
                    @endif

                    <form action="{{ route('contact.submit') }}" method="POST" class="contact-form">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="dx-label">Họ và tên *</label>
                                <input name="name" value="{{ old('name') }}" required maxlength="120" class="dx-input">
                            </div>
                            <div class="col-md-6">
                                <label class="dx-label">Email *</label>
                                <input type="email" name="email" value="{{ old('email') }}" required maxlength="160" class="dx-input">
                            </div>
                            <div class="col-md-6">
                                <label class="dx-label">Số điện thoại</label>
                                <input name="phone" value="{{ old('phone') }}" maxlength="30" class="dx-input">
                            </div>
                            <div class="col-md-6">
                                <label class="dx-label">Chủ đề *</label>
                                <input name="subject" value="{{ old('subject') }}" required maxlength="200" class="dx-input">
                            </div>
                            <div class="col-12">
                                <label class="dx-label">Nội dung *</label>
                                <textarea name="message" required maxlength="5000" rows="6" class="dx-textarea" style="resize: vertical;">{{ old('message') }}</textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="dx-btn dx-btn-primary"><i class="fa-solid fa-paper-plane"></i> Gửi phản ánh</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.hot-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.25rem; }
.hot-tile { display: block; padding: 1.8rem 1.5rem; text-align: center; background: var(--d-glass); border: 1px solid var(--d-line); border-radius: 16px; backdrop-filter: blur(20px); text-decoration: none; color: inherit; transition: transform .4s cubic-bezier(.2,.8,.2,1), border-color .3s, box-shadow .4s; }
.hot-tile:hover { transform: translateY(-6px); border-color: var(--d-line-hot); box-shadow: 0 24px 50px -18px rgba(0,0,0,.55); }
.ht-ico { width: 56px; height: 56px; margin: 0 auto 1rem; display: grid; place-items: center; background: linear-gradient(135deg, var(--d-red), var(--d-red-dark)); color: var(--d-gold); border-radius: 14px; font-size: 22px; box-shadow: 0 12px 26px -8px rgba(168,7,26,.55); transition: transform .45s cubic-bezier(.2,.8,.2,1); }
.hot-tile:hover .ht-ico { transform: rotate(-8deg) scale(1.08); }
.ht-num { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 1.7rem; letter-spacing: .02em; background: linear-gradient(135deg, var(--d-gold), var(--d-gold-2)); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; margin: 0; }
.hot-tile h4 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 14px; color: #fff; margin: .5rem 0 .4rem; }
.hot-tile p { font-size: 12px; color: var(--d-text-mute); line-height: 1.5; margin: 0; }

.info-list { margin: 2rem 0 1.5rem; }
.info-item { display: flex; gap: 1rem; padding: 1rem 0; border-bottom: 1px solid var(--d-line); }
.info-item:last-child { border-bottom: 0; }
.ii-ico { width: 44px; height: 44px; display: grid; place-items: center; background: linear-gradient(135deg, var(--d-red), var(--d-red-dark)); color: var(--d-gold); border-radius: 11px; font-size: 16px; flex-shrink: 0; }
.ii-lbl { font-size: 10px; color: var(--d-gold); text-transform: uppercase; letter-spacing: .2em; font-weight: 700; margin-bottom: .25rem; }
.ii-val { color: #fff; font-weight: 600; font-size: 14px; }
.ii-sub { color: var(--d-text-mute); font-size: 13px; margin-top: .2rem; }
.ii-link { color: var(--d-gold) !important; text-decoration: none; }
.ii-link:hover { color: #fff !important; }

.map-frame { aspect-ratio: 16 / 10; border-radius: 12px; overflow: hidden; border: 1px solid var(--d-line); margin-top: 1.5rem; filter: invert(.92) hue-rotate(180deg) saturate(.85); }
.map-frame iframe { width: 100%; height: 100%; border: 0; }

.form-alert { padding: .9rem 1.1rem; border-radius: 10px; font-size: 13.5px; margin-bottom: 1.2rem; display: flex; align-items: center; gap: .7rem; }
.form-alert-ok { background: rgba(34,197,94,.12); border: 1px solid rgba(34,197,94,.3); color: #4ade80; }
.form-alert-err { background: rgba(220,38,38,.12); border: 1px solid rgba(220,38,38,.3); color: #fca5a5; }
</style>
@endsection
