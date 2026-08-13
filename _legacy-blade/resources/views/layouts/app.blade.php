<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#a8071a">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="format-detection" content="telephone=yes">
    <title>@yield('title', $globalSettings['site_name'] ?? 'Bộ Công an Việt Nam') — Cổng thông tin điện tử</title>
    <meta name="description" content="@yield('description', $globalSettings['site_slogan'] ?? '')">
    <meta name="keywords" content="Bộ Công an, Công an nhân dân, an ninh, trật tự, dịch vụ công, VNeID, định danh điện tử">
    <meta name="author" content="Bộ Công an Việt Nam">

    {{-- Open Graph --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="{{ $globalSettings['site_name'] ?? 'Bộ Công an Việt Nam' }}">
    <meta property="og:title" content="@yield('title', $globalSettings['site_name'] ?? 'Bộ Công an Việt Nam')">
    <meta property="og:description" content="@yield('description', $globalSettings['site_slogan'] ?? '')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', url('/images/banners/ho-chi-minh-mausoleum.jpg'))">
    <meta property="og:locale" content="vi_VN">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'Bộ Công an Việt Nam')">
    <meta name="twitter:description" content="@yield('description', $globalSettings['site_slogan'] ?? '')">
    <meta name="twitter:image" content="@yield('og_image', url('/images/banners/ho-chi-minh-mausoleum.jpg'))">

    {{-- Canonical --}}
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/svg+xml" href="/images/emblem/cand-emblem.svg">
    <link rel="apple-touch-icon" href="/images/emblem/cand-emblem.svg">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="alternate" type="application/rss+xml" title="Tin tức Bộ Công an" href="{{ url('/feed') }}">

    {{-- noindex admin/login pages (SEO safety) --}}
    @php
        $_currentRouteName = request()->route()?->getName() ?? '';
        $_isAdmin = str_starts_with($_currentRouteName, 'admin.') || str_contains(request()->path(), 'admin');
        $_isAuth  = in_array($_currentRouteName, ['login', 'logout', 'register', 'password.request']);
    @endphp
    @if($_isAdmin || $_isAuth)
        <meta name="robots" content="noindex, nofollow, noarchive">
    @else
        <meta name="robots" content="index, follow">
    @endif

    {{-- JSON-LD Organization schema (SEO rich result) --}}
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "GovernmentOrganization",
        "name": "Bộ Công an Việt Nam",
        "alternateName": "Ministry of Public Security of Vietnam",
        "url": "{{ url('/') }}",
        "logo": "{{ url('/images/emblem/cand-emblem.svg') }}",
        "description": "Bộ Công an là cơ quan của Chính phủ Việt Nam thực hiện chức năng quản lý nhà nước về bảo vệ an ninh quốc gia, bảo đảm trật tự an toàn xã hội.",
        "sameAs": [
            "https://bocongan.gov.vn",
            "https://mps.gov.vn"
        ],
        "address": {
            "@@type": "PostalAddress",
            "streetAddress": "44 Yết Kiêu",
            "addressLocality": "Cửa Nam",
            "addressRegion": "Hà Nội",
            "addressCountry": "VN"
        },
        "contactPoint": [
            {
                "@@type": "ContactPoint",
                "telephone": "+84-113",
                "contactType": "Emergency",
                "areaServed": "VN",
                "availableLanguage": "Vietnamese"
            },
            {
                "@@type": "ContactPoint",
                "email": "bandoc@mps.gov.vn",
                "contactType": "Customer Service",
                "areaServed": "VN"
            }
        ]
    }
    </script>
    @if($_currentRouteName === 'home')
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "WebSite",
        "name": "{{ $globalSettings['site_name'] ?? 'Bộ Công an Việt Nam' }}",
        "url": "{{ url('/') }}",
        "inLanguage": "vi-VN",
        "potentialAction": {
            "@@type": "SearchAction",
            "target": "{{ url('/tim-kiem') }}?q={search_term_string}",
            "query-input": "required name=search_term_string"
        }
    }
    </script>
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- Bootstrap 5.3 (CSS first so Tailwind utilities override) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    {{-- AOS (Animate on Scroll) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">

    {{-- Tailwind v4 + custom theme via Vite build (no more CDN warning) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @verbatim
    <style>
        :root {
            --cand-red: #a8071a;
            --cand-red-dark: #7a0712;
            --cand-red-ink: #4a060e;
            --cand-red-light: #cf2238;
            --cand-gold: #b8860b;
            --cand-gold-light: #d4a017;
            --cand-navy: #0d1929;
            --cand-cream: #f5f3ec;
            --cand-paper: #f4f5f7;
            --cand-section-alt: #ffffff;
            --cand-ink: #020617;
            --cand-ink-strong: #0f172a;
            --cand-ink-soft: #334155;
            --cand-ink-mute: #64748b;
            --cand-line: #cbd5e1;
            --cand-line-soft: #e2e8f0;

            /* Bootstrap 5 variable overrides — palette CAND */
            --bs-primary: #a8071a;
            --bs-primary-rgb: 168, 7, 26;
            --bs-secondary: #0d1929;
            --bs-secondary-rgb: 13, 25, 41;
            --bs-warning: #d4a017;
            --bs-warning-rgb: 212, 160, 23;
            --bs-danger: #7a0712;
            --bs-danger-rgb: 122, 7, 18;
            --bs-body-font-family: 'Be Vietnam Pro', system-ui, -apple-system, sans-serif;
            --bs-body-color: #020617;
            --bs-link-color: #a8071a;
            --bs-link-color-rgb: 168, 7, 26;
            --bs-link-hover-color: #7a0712;
            --bs-border-radius: 4px;
            --bs-border-radius-lg: 6px;
            --bs-font-sans-serif: 'Be Vietnam Pro', system-ui, sans-serif;
        }
        /* Reset Bootstrap conflicts with Tailwind */
        .container, .container-fluid, .container-sm, .container-md, .container-lg, .container-xl { max-width: none; padding: 0; margin: 0; width: auto; }
        .bs-scope .container, .bs-scope .container-fluid { max-width: 1320px; padding-left: 1rem; padding-right: 1rem; margin-left: auto; margin-right: auto; }
        /* Bootstrap btn — keep only when used with bs-btn class */
        .btn:not(.bs-btn):not(.btn-close) { padding: revert; border: revert; background: revert; }

        /* Bootstrap component theming overrides */
        .btn-primary.bs-btn { background: linear-gradient(180deg, #a8071a, #7a0712); border-color: #4a060e; color: #fde047; font-weight: 600; letter-spacing: .04em; }
        .btn-primary.bs-btn:hover { background: linear-gradient(180deg, #7a0712, #4a060e); color: #fde047; box-shadow: 0 10px 24px -8px rgba(168,7,26,.45); }
        .btn-warning.bs-btn { background: linear-gradient(180deg, #fde047, #d4a017); color: #4a060e; border-color: #7c5c10; font-weight: 700; }
        .btn-warning.bs-btn:hover { background: linear-gradient(180deg, #d4a017, #b8860b); color: #4a060e; }
        .btn-outline-light.bs-btn { color: #fff; border-color: rgba(255,255,255,.55); }
        .btn-outline-light.bs-btn:hover { background: rgba(255,255,255,.12); color: #fde047; border-color: #fde047; }

        /* Bootstrap modal theming */
        .modal-content { border: 1px solid var(--cand-line); border-radius: 6px; box-shadow: 0 30px 80px -20px rgba(14,27,48,.4); }
        .modal-header { background: linear-gradient(135deg, #7a0712 0%, #4a060e 100%); color: #fff; border-radius: 5px 5px 0 0; padding: 1.2rem 1.5rem; }
        .modal-header .btn-close { filter: invert(1) brightness(2); }
        .modal-title { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; letter-spacing: -0.015em; }

        /* Bootstrap offcanvas theming */
        .offcanvas { background: linear-gradient(180deg, #0d1929 0%, #070e1a 100%); color: #fff; }
        .offcanvas-header { background: linear-gradient(135deg, #7a0712 0%, #4a060e 100%); border-bottom: 2px solid #d4a017; padding: 1.1rem 1.25rem; }
        .offcanvas-title { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; color: #fff; letter-spacing: -0.01em; }
        .offcanvas-header .btn-close { filter: invert(1) brightness(2); }
        .offcanvas-body { padding: 1.5rem 1.25rem; }
        .offcanvas-body .nav-link { color: rgba(255,255,255,.85); padding: .75rem 1rem; font-weight: 600; font-size: 14px; border-left: 3px solid transparent; transition: all .25s; text-transform: uppercase; letter-spacing: .06em; }
        .offcanvas-body .nav-link:hover, .offcanvas-body .nav-link.active { color: #fde047; border-left-color: #fde047; background: rgba(254,212,42,.08); }

        /* Bootstrap accordion theming */
        .accordion-item { background: transparent; border: 1px solid var(--cand-line); margin-bottom: .5rem; border-radius: 4px !important; overflow: hidden; }
        .accordion-button { background: #fff; font-weight: 600; color: #0d1929; padding: 1.1rem 1.4rem; font-size: 15px; letter-spacing: -0.005em; }
        .accordion-button:not(.collapsed) { background: linear-gradient(90deg, #7a0712, #4a060e); color: #fff; box-shadow: none; }
        .accordion-button:not(.collapsed)::after { filter: brightness(0) invert(1) sepia(1) saturate(5) hue-rotate(15deg); }
        .accordion-button:focus { box-shadow: 0 0 0 3px rgba(168,7,26,.15); border-color: #a8071a; }
        .accordion-body { background: var(--cand-cream); padding: 1.3rem 1.4rem; color: #334155; line-height: 1.7; font-size: 14.5px; }

        /* Bootstrap tooltip theming */
        .tooltip .tooltip-inner { background: #0d1929; color: #fde047; font-weight: 600; font-size: 12px; padding: .5rem .9rem; box-shadow: 0 8px 24px -8px rgba(0,0,0,.4); border: 1px solid #d4a017; }
        .tooltip .tooltip-arrow::before { border-top-color: #0d1929 !important; border-bottom-color: #0d1929 !important; }

        /* Bootstrap toast theming */
        .toast { background: #fff; border: 1px solid var(--cand-line); border-left: 4px solid #a8071a; box-shadow: 0 16px 40px -10px rgba(14,27,48,.28); }
        .toast-header { background: transparent; border-bottom: 1px solid var(--cand-line); color: #0d1929; font-weight: 700; }
        .toast.success { border-left-color: #16a34a; }
        .toast.success .toast-header strong { color: #15803d; }

        /* Bootstrap nav-pills theming */
        .nav-pills .nav-link { color: #334155; font-weight: 600; padding: .6rem 1.2rem; border-radius: 3px; }
        .nav-pills .nav-link.active { background: linear-gradient(180deg, #a8071a, #7a0712); color: #fde047; box-shadow: 0 4px 12px -4px rgba(168,7,26,.4); }

        /* Swiper customization */
        .swiper-pagination-bullet { background: #fff; opacity: .5; width: 10px; height: 10px; transition: all .3s; }
        .swiper-pagination-bullet-active { background: #fde047; opacity: 1; width: 28px; border-radius: 5px; box-shadow: 0 0 10px rgba(254,212,42,.6); }
        .swiper-button-next, .swiper-button-prev { color: #fff; background: rgba(0,0,0,.3); width: 48px; height: 48px; border-radius: 50%; backdrop-filter: blur(6px); border: 1px solid rgba(255,255,255,.25); transition: all .3s; }
        .swiper-button-next:hover, .swiper-button-prev:hover { background: rgba(168,7,26,.85); border-color: #fde047; transform: scale(1.08); }
        .swiper-button-next::after, .swiper-button-prev::after { font-size: 18px; font-weight: 800; }

        /* AOS extra easing */
        [data-aos] { pointer-events: auto; }

        /* =====================================
           SITE LOADER — CINEMATIC FIRST PAINT
           ===================================== */
        #siteLoader {
            position: fixed; inset: 0; z-index: 99999;
            display: grid; place-items: center;
            background: #0a0d14;
            transition: opacity .7s cubic-bezier(.6,0,.2,1), visibility 0s linear .7s;
        }
        #siteLoader.hidden { opacity: 0; visibility: hidden; pointer-events: none; }
        #siteLoader .sl-bg {
            position: absolute; inset: 0;
            background:
                radial-gradient(ellipse at 30% 30%, #7a0712 0%, transparent 55%),
                radial-gradient(ellipse at 70% 75%, #1e3a8a 0%, transparent 55%),
                radial-gradient(ellipse at center, #0d1929 0%, #0a0d14 80%);
        }
        #siteLoader .sl-mesh {
            position: absolute; inset: -10%;
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 80 80'><path d='M40 8 L46 28 L66 28 L50 40 L56 60 L40 48 L24 60 L30 40 L14 28 L34 28 Z' fill='%23fed42a' opacity='.04'/></svg>");
            background-size: 100px 100px;
            animation: slMeshDrift 14s linear infinite;
        }
        @keyframes slMeshDrift {
            to { transform: translate(-100px, -100px); }
        }
        #siteLoader .sl-center {
            position: relative; z-index: 2;
            display: flex; flex-direction: column; align-items: center; gap: 1.4rem;
        }
        #siteLoader .sl-orbit {
            position: absolute; top: 50%; left: 50%;
            transform: translate(-50%, calc(-50% - 2.6rem));
            width: 200px; height: 200px;
        }
        #siteLoader .sl-orbit span {
            position: absolute; inset: 0;
            border: 1px solid rgba(254,212,42,.3);
            border-radius: 50%;
            animation: slRingSpin 2.8s linear infinite;
        }
        #siteLoader .sl-orbit span:nth-child(2) {
            inset: -22px; border-style: dashed;
            border-color: rgba(254,212,42,.18);
            animation-direction: reverse;
            animation-duration: 4s;
        }
        #siteLoader .sl-orbit span::before {
            content: ''; position: absolute;
            top: -4px; left: 50%;
            width: 8px; height: 8px; border-radius: 50%;
            background: #fde047;
            box-shadow: 0 0 14px #fde047;
            transform: translateX(-50%);
        }
        @keyframes slRingSpin { to { transform: rotate(360deg); } }
        #siteLoader .sl-emblem {
            position: relative; z-index: 3;
            width: 130px; height: 130px;
            filter: drop-shadow(0 0 22px rgba(254,212,42,.55)) drop-shadow(0 12px 28px rgba(0,0,0,.5));
            animation: slEmblemIn 1.2s cubic-bezier(.2,.8,.2,1) both, slEmblemPulse 2s ease-in-out 1.2s infinite;
        }
        @keyframes slEmblemIn {
            from { opacity: 0; transform: scale(.4) rotate(-30deg); filter: blur(20px) drop-shadow(0 0 0 rgba(254,212,42,0)); }
            to   { opacity: 1; transform: scale(1) rotate(0); filter: blur(0) drop-shadow(0 0 22px rgba(254,212,42,.55)); }
        }
        @keyframes slEmblemPulse {
            0%, 100% { filter: drop-shadow(0 0 22px rgba(254,212,42,.55)) drop-shadow(0 12px 28px rgba(0,0,0,.5)); }
            50%      { filter: drop-shadow(0 0 36px rgba(254,212,42,.85)) drop-shadow(0 12px 28px rgba(0,0,0,.5)); }
        }
        #siteLoader .sl-wordmark { text-align: center; }
        #siteLoader .sl-w-line { display: block; color: #fff; }
        #siteLoader .sl-w-l1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800; font-size: 1.4rem; letter-spacing: .25em;
            animation: slTextIn .9s cubic-bezier(.2,.8,.2,1) .5s both;
        }
        #siteLoader .sl-w-l2 {
            color: #fde047; opacity: .85;
            font-size: .65rem; letter-spacing: .25em; font-weight: 600;
            margin-top: .55rem;
            animation: slTextIn .9s cubic-bezier(.2,.8,.2,1) .75s both;
        }
        @keyframes slTextIn {
            from { opacity: 0; transform: translateY(12px); letter-spacing: .5em; }
            to   { opacity: 1; transform: translateY(0); letter-spacing: .25em; }
        }
        #siteLoader .sl-progress {
            width: 200px; height: 2px;
            background: rgba(255,255,255,.1);
            margin-top: 1rem;
            overflow: hidden;
            animation: slTextIn .6s ease .9s both;
        }
        #siteLoader .sl-progress-bar {
            display: block; height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #fde047, #fff, #fde047);
            background-size: 200% 100%;
            animation: slProgressFill 1.4s cubic-bezier(.2,.8,.2,1) 1s forwards, slProgressShine 1.2s linear infinite;
            box-shadow: 0 0 12px rgba(254,212,42,.6);
        }
        @keyframes slProgressFill { to { width: 100%; } }
        @keyframes slProgressShine { to { background-position: 200% 0; } }
        @media (prefers-reduced-motion: reduce) {
            #siteLoader * { animation: none !important; }
        }

        /* =====================================
           ANIMATED MESH GRADIENT BACKGROUND
           ===================================== */
        .bg-mesh {
            position: absolute; inset: 0;
            opacity: .55;
            pointer-events: none;
        }
        .bg-mesh-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            mix-blend-mode: multiply;
            will-change: transform;
        }
        .bg-mesh-blob.m1 { width: 520px; height: 520px; top: -8%;  left: -6%; background: radial-gradient(circle, #b80f1f 0%, transparent 70%); opacity: .08; animation: meshFloat1 22s ease-in-out infinite; }
        .bg-mesh-blob.m2 { width: 460px; height: 460px; top: 22%;  right: -8%; background: radial-gradient(circle, #d4a017 0%, transparent 70%); opacity: .07; animation: meshFloat2 28s ease-in-out infinite; }
        .bg-mesh-blob.m3 { width: 580px; height: 580px; bottom: 18%; left: 30%; background: radial-gradient(circle, #1e3a8a 0%, transparent 70%); opacity: .06; animation: meshFloat3 32s ease-in-out infinite; }
        .bg-mesh-blob.m4 { width: 380px; height: 380px; bottom: -10%; right: 12%; background: radial-gradient(circle, #7a0712 0%, transparent 70%); opacity: .06; animation: meshFloat4 25s ease-in-out infinite; }
        @keyframes meshFloat1 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33%      { transform: translate(80px, 40px) scale(1.1); }
            66%      { transform: translate(-30px, 90px) scale(.95); }
        }
        @keyframes meshFloat2 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50%      { transform: translate(-100px, 70px) scale(1.15); }
        }
        @keyframes meshFloat3 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33%      { transform: translate(-70px, -50px) scale(1.08); }
            66%      { transform: translate(50px, -90px) scale(.92); }
        }
        @keyframes meshFloat4 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50%      { transform: translate(60px, -60px) scale(1.1); }
        }

        /* Floating gold dust particles */
        .bg-particles {
            position: absolute; inset: 0;
            pointer-events: none;
            overflow: hidden;
        }
        .bg-particle {
            position: absolute;
            width: 2px; height: 2px;
            background: #d4a017;
            border-radius: 50%;
            opacity: 0;
            box-shadow: 0 0 6px #fde047;
            animation: particleDrift linear infinite;
        }
        @keyframes particleDrift {
            0%   { transform: translateY(110vh) translateX(0); opacity: 0; }
            10%  { opacity: .8; }
            90%  { opacity: .6; }
            100% { transform: translateY(-10vh) translateX(60px); opacity: 0; }
        }

        /* Film grain global overlay */
        .bg-grain-overlay {
            position: fixed; inset: 0; z-index: 100;
            pointer-events: none;
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='180' height='180'><filter id='g'><feTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='2' stitchTiles='stitch' seed='3'/><feColorMatrix values='0 0 0 0 .9  0 0 0 0 .9  0 0 0 0 .9  0 0 0 .08 0'/></filter><rect width='100%25' height='100%25' filter='url(%23g)'/></svg>");
            mix-blend-mode: overlay;
            opacity: .35;
            animation: grainShift 1.2s steps(8) infinite;
        }
        @keyframes grainShift {
            0%   { transform: translate(0, 0); }
            12%  { transform: translate(-2%, -3%); }
            25%  { transform: translate(3%, 1%); }
            37%  { transform: translate(-1%, 4%); }
            50%  { transform: translate(2%, -2%); }
            62%  { transform: translate(-3%, 2%); }
            75%  { transform: translate(1%, -3%); }
            87%  { transform: translate(-2%, 1%); }
            100% { transform: translate(0, 0); }
        }

        @media (prefers-reduced-motion: reduce) {
            .bg-mesh-blob, .bg-particle, .bg-grain-overlay { animation: none !important; }
        }

        /* ============================================================
           DX-* GLOBAL DESIGN SYSTEM — Available to ALL pages
           ============================================================ */
        :root {
            --d-red: #a8071a;
            --d-red-dark: #7a0712;
            --d-gold: #fde047;
            --d-gold-2: #d4a017;
            --d-navy: #0d1929;
            --d-line: rgba(255,255,255,.08);
            --d-line-hot: rgba(254,212,42,.3);
            --d-glass: rgba(13,25,41,.55);
            --d-glass-2: rgba(13,25,41,.78);
            --d-text: #e2e8f0;
            --d-text-mute: #94a3b8;
        }
        .dx-section { position: relative; padding: 6rem 1.25rem; isolation: isolate; }
        .dx-section--narrow { padding: 4rem 1.25rem; }
        @media (max-width: 768px) { .dx-section { padding: 4rem 1rem; } .dx-section--narrow { padding: 3rem 1rem; } }
        .dx-container { max-width: 1280px; margin: 0 auto; position: relative; z-index: 2; }
        .dx-container-narrow { max-width: 960px; margin: 0 auto; position: relative; z-index: 2; }
        .dx-container-prose { max-width: 760px; margin: 0 auto; position: relative; z-index: 2; }

        .dx-head { text-align: center; margin-bottom: 3.5rem; }
        .dx-head--left { text-align: left; }
        .dx-kicker {
            display: inline-flex; align-items: center; gap: .55rem;
            padding: .4rem 1rem;
            background: rgba(254,212,42,.06);
            color: var(--d-gold);
            border: 1px solid rgba(254,212,42,.25);
            border-radius: 999px;
            font-size: 11px; font-weight: 700; letter-spacing: .25em; text-transform: uppercase;
            margin-bottom: 1.5rem;
            backdrop-filter: blur(10px);
        }
        .dx-kicker .dot { width: 6px; height: 6px; border-radius: 50%; background: var(--d-gold); box-shadow: 0 0 8px var(--d-gold); animation: dxDotPulse 1.6s ease-in-out infinite; }
        @keyframes dxDotPulse { 0%, 100% { opacity: 1; } 50% { opacity: .4; } }
        .dx-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: clamp(2rem, 4.5vw, 3.4rem);
            line-height: 1.05;
            letter-spacing: -0.035em;
            color: #fff;
            margin: 0 0 1.2rem;
        }
        .dx-title .grad, .dx-grad {
            background: linear-gradient(135deg, var(--d-gold) 0%, #fff 50%, var(--d-gold-2) 100%);
            background-size: 200% 100%;
            -webkit-background-clip: text; background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: dxGradShift 6s ease-in-out infinite;
        }
        @keyframes dxGradShift { 0%, 100% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } }
        .dx-lead { color: var(--d-text-mute); max-width: 640px; margin: 0 auto; font-size: 1.02rem; line-height: 1.7; }
        .dx-head--left .dx-lead { margin-left: 0; }

        .dx-card {
            background: var(--d-glass);
            border: 1px solid var(--d-line);
            border-radius: 16px;
            backdrop-filter: blur(20px) saturate(140%);
            -webkit-backdrop-filter: blur(20px) saturate(140%);
            transition: transform .45s cubic-bezier(.2,.8,.2,1), border-color .35s, box-shadow .45s, background .35s;
            position: relative;
            overflow: hidden;
            isolation: isolate;
            color: var(--d-text);
        }
        /* Shine sweep — diagonal light bar crosses card on hover */
        .dx-card::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(115deg, transparent 30%, rgba(254,212,42,.18) 48%, rgba(255,255,255,.25) 50%, rgba(254,212,42,.18) 52%, transparent 70%);
            background-size: 250% 100%;
            background-position: 150% 0;
            pointer-events: none;
            transition: background-position .9s cubic-bezier(.2,.8,.2,1);
            z-index: 1;
            mix-blend-mode: screen;
        }
        .dx-card:hover::before { background-position: -50% 0; }
        /* Animated gradient border on hover */
        .dx-card::after {
            content: ''; position: absolute; inset: 0;
            border-radius: inherit;
            padding: 1.5px;
            background: linear-gradient(90deg, var(--d-gold), var(--d-red), var(--d-gold), var(--d-red), var(--d-gold));
            background-size: 300% 100%;
            -webkit-mask: linear-gradient(#000, #000) content-box, linear-gradient(#000, #000);
            mask: linear-gradient(#000, #000) content-box, linear-gradient(#000, #000);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none; opacity: 0;
            transition: opacity .35s ease;
            z-index: 2;
            animation: borderFlow 3s linear infinite;
        }
        @keyframes borderFlow { to { background-position: 300% 0; } }
        .dx-card:hover::after { opacity: 1; }
        /* Content above the layers */
        .dx-card > * { position: relative; z-index: 3; }
        .dx-card:hover {
            border-color: transparent;
            background: var(--d-glass-2);
            transform: translateY(-6px) scale(1.005);
            box-shadow: 0 28px 60px -18px rgba(0,0,0,.6);
        }
        .dx-card.dx-card--pad { padding: 1.75rem; }

        .dx-btn {
            display: inline-flex; align-items: center; gap: .65rem;
            padding: .9rem 1.6rem;
            font-weight: 700; font-size: 13.5px; letter-spacing: .04em;
            border-radius: 999px;
            text-decoration: none;
            transition: transform .35s cubic-bezier(.2,.8,.2,1), box-shadow .35s, background .4s, color .3s;
            cursor: pointer; border: 0;
        }
        .dx-btn-primary {
            background: linear-gradient(120deg, var(--d-gold) 0%, var(--d-gold-2) 50%, var(--d-gold) 100%);
            background-size: 200% 100%;
            color: #4a060e;
            box-shadow: 0 12px 36px -8px rgba(254,212,42,.55), inset 0 1px 0 rgba(255,255,255,.4);
        }
        .dx-btn-primary:hover { background-position: 100% 0; transform: translateY(-3px); box-shadow: 0 18px 48px -10px rgba(254,212,42,.75); color: #4a060e; }
        .dx-btn-ghost { background: rgba(255,255,255,.05); color: #fff; border: 1px solid rgba(255,255,255,.2); backdrop-filter: blur(10px); }
        .dx-btn-ghost:hover { background: rgba(255,255,255,.12); border-color: var(--d-gold); color: var(--d-gold); transform: translateY(-3px); }
        .dx-btn-danger { background: linear-gradient(180deg, var(--d-red), var(--d-red-dark)); color: var(--d-gold); box-shadow: 0 12px 36px -8px rgba(168,7,26,.5); }
        .dx-btn-danger:hover { transform: translateY(-3px); box-shadow: 0 18px 48px -10px rgba(168,7,26,.7); color: var(--d-gold); }

        /* Breadcrumb dark */
        .dx-crumb {
            display: flex; align-items: center; gap: .5rem;
            color: var(--d-text-mute);
            font-size: 12.5px;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }
        .dx-crumb a { color: var(--d-text); text-decoration: none; transition: color .25s; }
        .dx-crumb a:hover { color: var(--d-gold); }
        .dx-crumb .sep { color: rgba(255,255,255,.2); font-size: 10px; }

        /* Form inputs dark */
        .dx-input, .dx-select, .dx-textarea {
            width: 100%;
            padding: .95rem 1.1rem;
            background: rgba(13,25,41,.85) !important;
            border: 1px solid rgba(255,255,255,.18);
            border-radius: 10px;
            color: #fff !important;
            font-size: 14px;
            transition: border-color .2s, box-shadow .2s, background .2s;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            backdrop-filter: blur(10px);
        }
        /* Custom dropdown arrow for select */
        .dx-select {
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'><path d='M1 1l5 5 5-5' stroke='%23fde047' stroke-width='1.8' fill='none' stroke-linecap='round' stroke-linejoin='round'/></svg>") !important;
            background-repeat: no-repeat !important;
            background-position: right 1rem center !important;
            background-size: 12px 8px !important;
            padding-right: 2.5rem !important;
            cursor: pointer;
        }
        .dx-input:focus, .dx-select:focus, .dx-textarea:focus {
            outline: none;
            border-color: var(--d-gold);
            background-color: rgba(13,25,41,.95) !important;
            box-shadow: 0 0 0 3px rgba(254,212,42,.15);
        }
        .dx-input::placeholder, .dx-textarea::placeholder { color: rgba(255,255,255,.45); }
        /* Native option dropdown — limited but works in Chrome/Firefox */
        .dx-select option { background: #0d1929 !important; color: #fff !important; padding: .5rem; }
        .dx-select option:checked { background: #7a0712 !important; color: var(--d-gold) !important; }
        /* Autofill fix — keep dark bg */
        .dx-input:-webkit-autofill, .dx-input:-webkit-autofill:focus, .dx-textarea:-webkit-autofill {
            -webkit-text-fill-color: #fff !important;
            -webkit-box-shadow: 0 0 0 1000px rgba(13,25,41,.95) inset !important;
            caret-color: #fff;
        }
        .dx-label { display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .15em; color: var(--d-gold); margin-bottom: .55rem; }

        /* Pagination dark */
        .pagination-pro nav { gap: 4px; display: flex; justify-content: center; flex-wrap: wrap; }
        .pagination-pro nav span, .pagination-pro nav a {
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 38px; height: 38px;
            padding: 0 .65rem;
            color: var(--d-text) !important;
            background: var(--d-glass) !important;
            border: 1px solid var(--d-line) !important;
            border-radius: 8px;
            font-size: 13px;
            transition: all .25s;
            text-decoration: none !important;
            backdrop-filter: blur(10px);
        }
        .pagination-pro nav a:hover { background: var(--d-glass-2) !important; border-color: var(--d-line-hot) !important; color: var(--d-gold) !important; }
        .pagination-pro nav span[aria-current="page"] span, .pagination-pro nav .bg-white {
            background: linear-gradient(180deg, var(--d-red), var(--d-red-dark)) !important;
            color: var(--d-gold) !important;
            border-color: var(--d-red-dark) !important;
            box-shadow: 0 6px 16px -4px rgba(168,7,26,.5);
        }

        /* ============================================================
           COMPATIBILITY SHIM — auto-dark old surfaces
           ============================================================ */
        .section-white, .section-paper, .section-cream { background: transparent !important; }
        .section-white *, .section-paper *, .section-cream * { /* let cards handle bg */ }
        .news-card, .leader-card, .leader-card-v2, .service-card, .dept-tile, .post-card, .doc-card, .stat-tile {
            background: var(--d-glass) !important;
            border-color: var(--d-line) !important;
            color: var(--d-text) !important;
            backdrop-filter: blur(20px) !important;
        }
        .news-card:hover, .leader-card:hover, .leader-card-v2:hover, .service-card:hover, .dept-tile:hover {
            background: var(--d-glass-2) !important;
            border-color: var(--d-line-hot) !important;
        }
        .text-cand-navy, .text-cand-ink, .text-cand-inkStrong { color: #fff !important; }
        .text-cand-inkSoft { color: var(--d-text) !important; }
        .text-cand-inkMute { color: var(--d-text-mute) !important; }
        .border-cand-line, .border-cand-lineSoft { border-color: var(--d-line) !important; }
        .bg-cand-cream, .bg-cand-cream2, .bg-cand-paper, .bg-white { background: var(--d-glass) !important; color: var(--d-text); }
        /* Keep modals and certain dialogs light (already styled) */
        .modal-content, .modal-content * .form-control, .modal-content .form-select,
        .toast { background: revert; color: revert; }
        .modal-body, .modal-body * { color: #06080f; }
        .modal-body .text-cand-navy, .modal-body .text-cand-ink, .modal-body h2, .modal-body h3, .modal-body h4 { color: #06080f !important; }
        .modal-body .text-cand-inkSoft, .modal-body .text-cand-inkMute { color: #475569 !important; }
        .modal-body input, .modal-body select, .modal-body textarea { background: #fff !important; color: #06080f !important; border-color: #cbd5e1 !important; }
        .modal-body input::placeholder, .modal-body textarea::placeholder { color: #94a3b8 !important; }
        /* Article prose dark */
        .prose-vn, .prose-vn p, .prose-vn li, .prose-vn td { color: var(--d-text) !important; }
        .prose-vn h2, .prose-vn h3, .prose-vn h4, .prose-vn strong { color: #fff !important; }
        .prose-vn a { color: var(--d-gold) !important; }
        .prose-vn blockquote { background: rgba(254,212,42,.04) !important; border-left-color: var(--d-gold) !important; color: var(--d-text) !important; }
        .prose-vn ul li::before { background: var(--d-gold) !important; }
        /* Tables dark */
        table.table { color: var(--d-text); }
        table.table thead th { background: var(--d-glass-2) !important; color: var(--d-gold) !important; border-color: var(--d-line) !important; }
        table.table td { background: var(--d-glass) !important; border-color: var(--d-line) !important; }
        table.table tr:hover td { background: var(--d-glass-2) !important; }
        /* Old btn-primary / btn-secondary keep on dark */
        a.btn-primary, button.btn-primary:not(.bs-btn) {
            background: linear-gradient(180deg, var(--d-red), var(--d-red-dark)) !important;
            color: var(--d-gold) !important;
            border-color: transparent !important;
        }
        a.btn-secondary, button.btn-secondary:not(.bs-btn) {
            background: rgba(255,255,255,.05) !important;
            color: #fff !important;
            border-color: rgba(255,255,255,.2) !important;
            backdrop-filter: blur(10px);
        }
        a.btn-gold-outline, button.btn-gold-outline {
            background: transparent !important;
            color: var(--d-gold) !important;
            border-color: var(--d-gold) !important;
        }

        /* ============================================================
           CURSOR TRAIL — gold comet trail (8 dots fading behind cursor)
           ============================================================ */
        /* CURSOR TRAIL — always styled, JS controls visibility on non-pointer devices */
        .trail-dot {
            position: fixed; top: 0; left: 0;
            border-radius: 50%;
            pointer-events: none;
            z-index: 99998;
            opacity: 0;
            transform: translate(-50%, -50%);
            transition: opacity .15s ease-out;
        }
        @media (hover: hover) and (pointer: fine) {
            html.has-trail-cursor { cursor: default; }
            .trail-dot {
                width: 10px; height: 10px;
                background: var(--d-gold);
                box-shadow: 0 0 14px var(--d-gold), 0 0 28px rgba(254,212,42,.5);
            }
            .trail-dot.t1 { width: 14px; height: 14px; opacity: 1; box-shadow: 0 0 18px var(--d-gold), 0 0 36px rgba(254,212,42,.6); }
            .trail-dot.t2 { width: 11px; height: 11px; opacity: .85; background: #fde047; }
            .trail-dot.t3 { width: 9px;  height: 9px;  opacity: .7;  background: #ffd970; }
            .trail-dot.t4 { width: 8px;  height: 8px;  opacity: .55; background: #ffc760; }
            .trail-dot.t5 { width: 7px;  height: 7px;  opacity: .45; background: #ffb845; box-shadow: 0 0 10px #d4a017; }
            .trail-dot.t6 { width: 5px;  height: 5px;  opacity: .35; background: #ff6b6b; box-shadow: 0 0 8px #ff5a5a; }
            .trail-dot.t7 { width: 4px;  height: 4px;  opacity: .25; background: #ff5a5a; box-shadow: 0 0 7px #ff3050; }
            .trail-dot.t8 { width: 3px;  height: 3px;  opacity: .18; background: #ff3050; box-shadow: 0 0 6px #a8071a; }
        }
        /* Old cursor elements hidden if still in DOM */
        #cursor-outer, #cursor-inner { display: none !important; }

        /* (img-reveal removed — was hiding leader images when observer didn't fire reliably) */

        /* Text scramble pseudo class — fixed-width during animation */
        .text-scramble.is-scrambling { font-variant-numeric: tabular-nums; }

        * { -webkit-tap-highlight-color: transparent; }
        html { scroll-behavior: smooth; background: #06080f !important; }
        body {
            font-family: 'Be Vietnam Pro', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            background: transparent !important;
            color: #e2e8f0;
            font-size: 16px;
            font-weight: 400;
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
            overflow-x: hidden;
        }
        /* Emblem 3D background — fixed behind all body children */
        #vantaBg {
            position: fixed; inset: 0;
            z-index: -1;
            pointer-events: none;
            background: linear-gradient(180deg, #06080f 0%, #0a0f1c 50%, #06080f 100%);
            perspective: 1400px;
            perspective-origin: 50% 50%;
            overflow: hidden;
        }
        /* Background emblem removed — only hero logo on right */
        /* Radial atmosphere overlay (subtle aurora) */
        #vantaBg::after {
            content: ''; position: absolute; inset: 0;
            background:
                radial-gradient(ellipse 60% 50% at 20% 20%, rgba(168,7,26,.25), transparent 60%),
                radial-gradient(ellipse 50% 40% at 80% 80%, rgba(30,58,138,.22), transparent 60%),
                radial-gradient(ellipse 40% 30% at 50% 100%, rgba(254,212,42,.15), transparent 70%);
            pointer-events: none;
            animation: auroraShift 14s ease-in-out infinite;
        }
        @keyframes auroraShift {
            0%, 100% { transform: translate(0, 0); }
            50%      { transform: translate(20px, -20px); }
        }

        /* ============================
           BACKGROUND - professional paper feel
           ============================ */
        .bg-stage {
            position: fixed; inset: 0; z-index: -10;
            pointer-events: none;
            overflow: hidden;
        }
        /* Layer 1: Subtle gradient base */
        .bg-grain {
            position: absolute; inset: 0;
            background:
                linear-gradient(180deg,
                    #f8f9fb 0%,
                    #f4f5f7 30%,
                    #eff1f4 100%);
        }
        /* Layer 2: Paper grain (SVG noise) */
        .bg-grain::before {
            content: ''; position: absolute; inset: 0;
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='280' height='280'><filter id='n'><feTurbulence type='fractalNoise' baseFrequency='.92' numOctaves='3' stitchTiles='stitch' seed='5'/><feColorMatrix values='0 0 0 0 .05  0 0 0 0 .05  0 0 0 0 .1  0 0 0 .12 0'/></filter><rect width='100%25' height='100%25' filter='url(%23n)'/></svg>");
            mix-blend-mode: multiply;
            opacity: .55;
        }
        /* Layer 3: Faint blueprint grid */
        .bg-grain::after {
            content: ''; position: absolute; inset: 0;
            background-image:
                linear-gradient(to right, rgba(15,23,42,.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(15,23,42,.04) 1px, transparent 1px);
            background-size: 64px 64px;
            opacity: .9;
            mask: linear-gradient(180deg, rgba(0,0,0,.85), rgba(0,0,0,.4) 60%, transparent);
            -webkit-mask: linear-gradient(180deg, rgba(0,0,0,.85), rgba(0,0,0,.4) 60%, transparent);
        }
        /* Layer 4: Single accent orb at top */
        .bg-orb {
            position: absolute; border-radius: 50%;
            filter: blur(140px);
        }
        .bg-orb.o1 { width: 600px; height: 600px; top: -260px; right: -180px; background: #a8071a; opacity: .06; }
        .bg-orb.o2 { width: 480px; height: 480px; top: 50%; left: -200px; background: #1e293b; opacity: .04; }
        /* Layer 5: Top decorative band */
        .bg-corner {
            position: absolute; top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg,
                var(--cand-red) 0%, var(--cand-red) 33%,
                var(--cand-gold-light) 33%, var(--cand-gold-light) 66%,
                var(--cand-red) 66%, var(--cand-red) 100%);
            display: block;
            opacity: 1;
            z-index: 100;
            top: auto; bottom: auto;
            width: auto;
        }
        .bg-rules, .bg-stars { display: none; }

        /* Section background variants */
        .section-paper { background: transparent; position: relative; }
        .section-white {
            background: #fff;
            position: relative;
            border-top: 1px solid var(--cand-line-soft);
            border-bottom: 1px solid var(--cand-line-soft);
        }
        .section-cream {
            background:
                linear-gradient(180deg, #f5f3ec 0%, #efeadb 100%);
            position: relative;
            border-top: 1px solid #e0d9c5;
            border-bottom: 1px solid #e0d9c5;
        }
        .section-cream::before {
            content: ''; position: absolute; inset: 0;
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='200' height='200'><filter id='nc'><feTurbulence type='fractalNoise' baseFrequency='.7' numOctaves='2' stitchTiles='stitch' seed='3'/><feColorMatrix values='0 0 0 0 .15  0 0 0 0 .12  0 0 0 0 .05  0 0 0 .08 0'/></filter><rect width='100%25' height='100%25' filter='url(%23nc)'/></svg>");
            mix-blend-mode: multiply;
            opacity: .5;
            pointer-events: none;
        }

        /* ============================
           TYPOGRAPHY — Be Vietnam Pro (designed for Vietnamese)
           ============================ */
        .font-display {
            font-family: 'Plus Jakarta Sans', 'Be Vietnam Pro', sans-serif;
            font-weight: 800;
            letter-spacing: -0.025em;
        }
        .font-display-italic {
            font-family: 'Be Vietnam Pro', sans-serif;
            font-weight: 800;
            color: var(--cand-red);
            letter-spacing: -0.015em;
        }
        .font-cormorant {
            font-family: 'Be Vietnam Pro', sans-serif;
            font-weight: 500;
        }

        .kicker {
            display: inline-flex; align-items: center; gap: .65rem;
            font-size: .73rem; font-weight: 800;
            text-transform: uppercase; letter-spacing: .25em;
            color: var(--cand-red-dark);
        }
        .kicker::before {
            content: ''; width: 36px; height: 2px;
            background: var(--cand-red);
            display: inline-block;
        }
        .kicker.center::before { width: 36px; }
        .kicker.center::after {
            content: ''; width: 36px; height: 2px;
            background: var(--cand-red);
            display: inline-block;
        }

        .section-title {
            font-family: 'Plus Jakarta Sans', 'Be Vietnam Pro', sans-serif;
            font-weight: 800;
            color: #020617;
            line-height: 1.1;
            letter-spacing: -0.025em;
        }

        /* Double rule (gold) */
        .rule-gold {
            position: relative;
            height: 5px;
            width: 80px;
            margin: 1rem 0 1.5rem;
        }
        .rule-gold::before, .rule-gold::after {
            content: ''; position: absolute; left: 0; right: 0;
            background: var(--cand-gold);
        }
        .rule-gold::before { top: 0; height: 2px; }
        .rule-gold::after  { top: 4px; height: 1px; opacity: .65; }
        .rule-gold.center { margin: 1rem auto 1.5rem; }

        /* ============================
           ORNAMENT DIVIDER
           ============================ */
        .ornament-divider {
            display: flex; align-items: center;
            gap: 1.25rem;
            color: var(--cand-gold);
            margin: 0 auto;
            max-width: 480px;
        }
        .ornament-divider .line {
            flex: 1; height: 1px;
            background: linear-gradient(90deg, transparent, var(--cand-gold) 30%, var(--cand-gold) 70%, transparent);
            opacity: .55;
        }
        .ornament-divider .ornament { display: inline-flex; }
        .ornament-compact { max-width: 240px; }

        /* ============================
           HEADER & NAV
           ============================ */
        .emergency-band {
            background: linear-gradient(90deg, #5a0810 0%, var(--cand-red) 50%, #5a0810 100%);
            color: #fff;
            font-size: 12.5px;
            border-bottom: 1px solid rgba(255,255,255,.08);
            position: relative;
            z-index: 60;
        }
        .emergency-band a { color: rgba(255,255,255,.92); }
        .emergency-band a:hover { color: #fde047; }
        .emergency-band .star-divider {
            display: inline-block; width: 3px; height: 3px;
            background: rgba(255,255,255,.4); border-radius: 50%; margin: 0 10px;
        }

        .flag-stripe {
            height: 3px;
            background: linear-gradient(90deg, var(--cand-red) 50%, var(--cand-gold-light) 50%);
        }

        .site-header {
            background: rgba(6, 8, 15, 0.78);
            backdrop-filter: blur(20px) saturate(160%);
            -webkit-backdrop-filter: blur(20px) saturate(160%);
            border-bottom: 1px solid rgba(255,255,255,.08);
            box-shadow: 0 1px 0 rgba(0,0,0,.4);
            transition: box-shadow .25s ease, background .25s ease;
            color: #e2e8f0;
        }
        .site-header.scrolled {
            background: rgba(6, 8, 15, 0.92);
            box-shadow: 0 8px 24px -8px rgba(0,0,0,.5);
            border-bottom-color: rgba(254,212,42,.2);
        }
        .site-header .text-cand-navy, .site-header .text-cand-ink, .site-header .text-cand-inkStrong { color: #e2e8f0 !important; }
        .site-header .text-cand-inkSoft { color: #94a3b8 !important; }
        .site-header .nav-link { color: rgba(255,255,255,.78) !important; }
        .site-header .nav-link:hover, .site-header .nav-link.active { color: #fde047 !important; }
        .site-header nav.border-t { border-color: rgba(255,255,255,.06) !important; background: rgba(255,255,255,.02) !important; }
        .site-header .border-cand-line, .site-header .border-cand-lineSoft { border-color: rgba(255,255,255,.08) !important; }
        .site-header input { background: rgba(255,255,255,.05) !important; border-color: rgba(255,255,255,.12) !important; color: #fff !important; }
        .site-header input::placeholder { color: rgba(255,255,255,.4) !important; }

        /* Crest mini (header) */
        .crest-mini {
            position: relative; width: 52px; height: 52px;
            transition: transform .5s cubic-bezier(.2,.8,.2,1);
        }
        .crest-mini::before {
            content: ''; position: absolute; inset: -4px;
            border-radius: 50%;
            background: conic-gradient(from 0deg, var(--cand-gold-light), var(--cand-gold), var(--cand-gold-light), var(--cand-gold), var(--cand-gold-light));
            opacity: .5;
            animation: crestSpin 12s linear infinite;
        }
        .crest-mini::after {
            content: ''; position: absolute; inset: 0;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, var(--cand-red-light), var(--cand-red) 60%, var(--cand-red-dark));
            border: 2px solid #fff;
            box-shadow: 0 4px 14px -4px rgba(184,15,31,.55);
        }
        @keyframes crestSpin { to { transform: rotate(360deg); } }
        .crest-mini i {
            position: absolute; inset: 0; display: grid; place-items: center;
            color: var(--cand-gold-light); font-size: 22px;
            text-shadow: 0 1px 2px rgba(0,0,0,.4);
            z-index: 1;
        }
        a:hover .crest-mini { transform: rotate(-12deg) scale(1.05); }

        /* Nav links */
        .nav-link {
            position: relative;
            font-weight: 700;
            color: #0f172a;
            padding: 16px 0;
            font-size: 13.5px;
            letter-spacing: .05em;
            transition: color .2s;
        }
        .nav-link:hover { color: var(--cand-red); }
        .nav-link.active { color: var(--cand-red); }
        .nav-link.active::after,
        .nav-link:hover::after {
            content: ''; position: absolute;
            left: 0; right: 0; bottom: 0;
            height: 3px; background: var(--cand-red);
        }

        /* ============================
           BUTTONS
           ============================ */
        .btn-primary {
            display: inline-flex; align-items: center; gap: .55rem;
            padding: .85rem 1.6rem;
            background: var(--cand-red);
            color: #fff;
            font-weight: 600;
            font-size: 14px;
            border: 1px solid var(--cand-red-dark);
            border-radius: 3px;
            letter-spacing: .03em;
            box-shadow:
                inset 0 1px 0 rgba(255,255,255,.12),
                0 4px 12px -4px rgba(168,7,26,.35);
            transition: all .25s;
            position: relative;
            overflow: hidden;
        }
        .btn-primary::after {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(120deg, transparent 30%, rgba(255,255,255,.25) 50%, transparent 70%);
            transform: translateX(-100%);
            transition: transform .8s;
        }
        .btn-primary:hover {
            background: var(--cand-red-dark);
            transform: translateY(-2px);
            box-shadow:
                inset 0 1px 0 rgba(255,255,255,.12),
                0 10px 24px -6px rgba(168,7,26,.5);
        }
        .btn-primary:hover::after { transform: translateX(100%); }

        .btn-secondary {
            display: inline-flex; align-items: center; gap: .55rem;
            padding: .85rem 1.6rem;
            background: #fff;
            color: #1e293b;
            font-weight: 600;
            font-size: 14px;
            border: 1px solid var(--cand-line);
            border-radius: 3px;
            letter-spacing: .03em;
            transition: all .2s;
        }
        .btn-secondary:hover {
            border-color: var(--cand-red);
            color: var(--cand-red);
            transform: translateY(-1px);
        }

        .btn-ghost {
            display: inline-flex; align-items: center; gap: .55rem;
            color: var(--cand-navy); font-weight: 600; font-size: 13px;
            text-transform: uppercase; letter-spacing: .14em;
            border-bottom: 1px solid transparent;
            padding-bottom: 2px;
            transition: all .2s;
        }
        .btn-ghost:hover { color: var(--cand-red); border-bottom-color: var(--cand-red); }

        .btn-gold-outline {
            display: inline-flex; align-items: center; gap: .55rem;
            padding: .8rem 1.5rem;
            background: transparent;
            color: var(--cand-gold-light);
            font-weight: 600; font-size: 14px;
            border: 1px solid rgba(254,212,42,.4);
            transition: all .2s;
        }
        .btn-gold-outline:hover {
            background: var(--cand-gold);
            color: var(--cand-red-dark);
            border-color: var(--cand-gold);
        }

        /* ============================
           CARDS
           ============================ */
        .ed-card {
            background: #fff;
            border: 1px solid var(--cand-line-soft);
            border-radius: 4px;
            box-shadow: 0 1px 2px rgba(15,23,42,.04), 0 4px 12px -8px rgba(15,23,42,.08);
            transition: all .3s cubic-bezier(.2,.8,.2,1);
            position: relative;
        }
        .ed-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 2px 4px rgba(15,23,42,.06), 0 18px 36px -16px rgba(15,23,42,.22);
            border-color: rgba(168,7,26,.45);
        }
        .ed-card-cream {
            background: #fbf8f0;
            border: 1px solid #e0d9c5;
            border-radius: 4px;
            box-shadow: 0 1px 2px rgba(15,23,42,.04);
        }

        /* Frame card (ribbon corner) */
        .frame-card {
            background: #fff;
            border: 1px solid var(--cand-line);
            position: relative;
            transition: all .35s;
        }
        .frame-card::before, .frame-card::after {
            content: '';
            position: absolute; width: 16px; height: 16px;
            border: 2px solid var(--cand-gold);
            opacity: 0;
            transition: opacity .3s;
        }
        .frame-card::before { top: -1px; left: -1px; border-right: 0; border-bottom: 0; }
        .frame-card::after { bottom: -1px; right: -1px; border-left: 0; border-top: 0; }
        .frame-card:hover::before, .frame-card:hover::after { opacity: 1; }

        /* Headline link */
        .headline-link {
            color: #020617;
            font-weight: 700;
            line-height: 1.35;
            transition: color .2s;
        }
        .headline-link:hover { color: var(--cand-red); }

        .cat-tag {
            display: inline-flex; align-items: center; gap: .4rem;
            padding: .3rem .75rem;
            font-size: 10.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .12em;
            background: #fff;
            color: var(--cand-red-dark);
            border-left: 3px solid var(--cand-red);
            border-radius: 0 2px 2px 0;
            box-shadow: 0 1px 3px rgba(15,23,42,.08);
        }

        /* Marquee */
        .marquee { mask: linear-gradient(90deg, transparent, #000 6%, #000 94%, transparent); }
        .marquee-track { animation: scrollX 55s linear infinite; }
        @keyframes scrollX { from { transform: translateX(0); } to { transform: translateX(-50%); } }

        /* ============================
           REVEAL & ANIMATIONS
           ============================ */
        .reveal { opacity: 0; transform: translateY(24px); transition: opacity .9s ease, transform .9s cubic-bezier(.2,.8,.2,1); }
        .reveal.in { opacity: 1; transform: translateY(0); }
        .reveal.delay-1 { transition-delay: .08s; }
        .reveal.delay-2 { transition-delay: .16s; }
        .reveal.delay-3 { transition-delay: .24s; }
        .reveal.delay-4 { transition-delay: .32s; }
        .reveal-left  { opacity: 0; transform: translateX(-30px); transition: opacity .9s ease, transform .9s cubic-bezier(.2,.8,.2,1); }
        .reveal-left.in  { opacity: 1; transform: translateX(0); }
        .reveal-right { opacity: 0; transform: translateX(30px); transition: opacity .9s ease, transform .9s cubic-bezier(.2,.8,.2,1); }
        .reveal-right.in { opacity: 1; transform: translateX(0); }
        .reveal-scale { opacity: 0; transform: scale(.92); transition: opacity .9s ease, transform .9s cubic-bezier(.2,.8,.2,1); }
        .reveal-scale.in { opacity: 1; transform: scale(1); }

        /* Scroll progress */
        #scrollProgress {
            position: fixed; top: 0; left: 0;
            height: 3px; width: 0%;
            background: linear-gradient(90deg, var(--cand-red), var(--cand-gold-light), var(--cand-red));
            background-size: 200% 100%;
            z-index: 100; pointer-events: none;
            box-shadow: 0 0 14px rgba(254,212,42,.55);
            transition: width .12s ease-out;
            animation: progressShine 3s linear infinite;
        }
        @keyframes progressShine { from { background-position: 0% 0; } to { background-position: 200% 0; } }

        /* Page transition — CINEMATIC CURTAIN */
        #pageTransition {
            position: fixed; inset: 0;
            display: flex; flex-direction: column;
            pointer-events: none;
            z-index: 9998;
        }
        #pageTransition .pt-bar {
            flex: 1; position: relative; overflow: hidden;
            background: linear-gradient(90deg, #7a0712 0%, #4a060e 100%);
            transform: translateX(-101%) skewX(-3deg);
            transition: transform .65s cubic-bezier(.83,.01,.18,1);
            box-shadow: inset 0 0 60px rgba(254,212,42,.08);
        }
        /* Gold star on each bar — appears when bar is fully in */
        #pageTransition .pt-bar::after {
            content: ''; position: absolute; inset: 0;
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 60 60'><path d='M30 8 L34 22 L48 22 L37 31 L41 45 L30 36 L19 45 L23 31 L12 22 L26 22 Z' fill='%23fed42a' opacity='.05'/></svg>");
            background-size: 80px 80px;
            opacity: 0;
            transition: opacity .35s ease .25s;
        }
        #pageTransition .pt-bar:nth-child(2) {
            background: linear-gradient(90deg, #4a060e 0%, #7a0712 100%);
            transform: translateX(101%) skewX(-3deg);
        }
        #pageTransition.in .pt-bar { transform: translateX(0) skewX(0); }
        #pageTransition.in .pt-bar::after { opacity: 1; }
        #pageTransition.in .pt-bar:nth-child(1) { transition-delay: 0s; }
        #pageTransition.in .pt-bar:nth-child(2) { transition-delay: .08s; }
        #pageTransition.in .pt-bar:nth-child(3) { transition-delay: .16s; }

        /* Optional: gold center line + emblem during transition */
        #pageTransition .pt-emblem {
            position: absolute; top: 50%; left: 50%;
            width: 80px; height: 80px;
            transform: translate(-50%, -50%) scale(0) rotate(-90deg);
            opacity: 0;
            transition: transform .7s cubic-bezier(.2,.8,.2,1) .2s, opacity .5s ease .2s;
            z-index: 10;
            filter: drop-shadow(0 0 30px rgba(254,212,42,.7));
        }
        #pageTransition.in .pt-emblem { transform: translate(-50%, -50%) scale(1) rotate(0); opacity: 1; }

        /* Page entrance — blur + fade (replaces simple fadeIn) */
        @keyframes pageReveal {
            from { opacity: 0; transform: translateY(12px); filter: blur(8px); }
            60%  { filter: blur(2px); }
            to   { opacity: 1; transform: translateY(0); filter: blur(0); }
        }

        /* Back to top */
        #backToTop {
            position: fixed; right: 1.25rem; bottom: 1.25rem;
            width: 44px; height: 44px; border-radius: 50%;
            background: linear-gradient(180deg, var(--cand-red), var(--cand-red-dark));
            color: var(--cand-gold-light);
            font-size: 14px;
            display: grid; place-items: center;
            box-shadow: 0 10px 24px -10px rgba(184,15,31,.6), inset 0 1px 0 rgba(255,255,255,.2);
            border: 1px solid rgba(254,212,42,.35);
            opacity: 0; transform: translateY(20px) scale(.85);
            transition: opacity .35s, transform .35s cubic-bezier(.2,.8,.2,1), box-shadow .25s;
            z-index: 70; cursor: pointer;
        }
        #backToTop.show { opacity: 1; transform: translateY(0) scale(1); }
        #backToTop:hover { box-shadow: 0 16px 30px -10px rgba(184,15,31,.75); transform: translateY(-3px) scale(1.04); }

        /* Magnetic button effect */
        .magnetic { display: inline-block; transition: transform .25s cubic-bezier(.2,.8,.2,1); will-change: transform; }
        .magnetic-inner { display: inline-flex; align-items: center; gap: .6rem; transition: transform .2s ease; }

        /* Page entrance fade-in */
        main { animation: pageReveal .9s cubic-bezier(.2,.8,.2,1) both; }

        /* =====================================
           SECTION TITLE — CINEMATIC TEXT REVEAL
           ===================================== */
        .section-title-pro {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            letter-spacing: -0.025em;
            line-height: 1.05;
            position: relative;
            overflow: hidden;
            display: inline-block;
        }
        .text-reveal { display: inline-block; overflow: hidden; line-height: 1.15; }
        .text-reveal > span {
            display: inline-block;
            transform: translateY(110%) rotate(3deg);
            opacity: 0;
            transition: transform 1s cubic-bezier(.2,.8,.2,1), opacity .6s ease;
            will-change: transform;
        }
        .text-reveal.in > span { transform: translateY(0) rotate(0); opacity: 1; }
        .text-reveal.in > span:nth-child(2) { transition-delay: .05s; }
        .text-reveal.in > span:nth-child(3) { transition-delay: .10s; }
        .text-reveal.in > span:nth-child(4) { transition-delay: .15s; }
        .text-reveal.in > span:nth-child(5) { transition-delay: .20s; }
        .text-reveal.in > span:nth-child(6) { transition-delay: .25s; }
        .text-reveal.in > span:nth-child(7) { transition-delay: .30s; }
        .text-reveal.in > span:nth-child(8) { transition-delay: .35s; }
        @media (prefers-reduced-motion: reduce) {
            .text-reveal > span { transform: none !important; opacity: 1 !important; }
        }

        /* =====================================
           SECTION DIAGONAL DIVIDERS
           ===================================== */
        .section-divider {
            position: relative;
            height: 80px;
            background: transparent;
            overflow: hidden;
            margin-top: -2px;
        }
        .section-divider svg {
            position: absolute; inset: 0;
            width: 100%; height: 100%;
            display: block;
        }
        .section-divider--diagonal-red { background: var(--cand-red-ink); }
        .section-divider--diagonal-cream { background: var(--cand-cream); }
        .section-divider--diagonal-navy { background: var(--cand-navy); }

        /* Decorative section corner stamp */
        .section-stamp {
            position: absolute; top: 1.5rem; right: 1.5rem;
            width: 90px; height: 90px;
            border: 1px solid var(--cand-gold-light);
            border-radius: 50%;
            display: grid; place-items: center;
            opacity: .5;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .25em;
            color: var(--cand-red-dark);
            text-transform: uppercase;
            text-align: center;
            line-height: 1.4;
            transform: rotate(-12deg);
            pointer-events: none;
        }
        .section-stamp::before {
            content: ''; position: absolute; inset: 6px;
            border: 1px dashed rgba(212,160,23,.55);
            border-radius: 50%;
        }

        /* Vertical accent rule for headlines */
        .h-accent-rule {
            position: relative;
            padding-left: 1.25rem;
        }
        .h-accent-rule::before {
            content: ''; position: absolute;
            left: 0; top: .15em; bottom: .15em;
            width: 4px;
            background: linear-gradient(180deg, var(--cand-red), var(--cand-gold-light));
            border-radius: 2px;
        }

        /* Smooth scroll */
        html { scroll-behavior: smooth; }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            main { animation: none; }
            #pageTransition, #scrollProgress { display: none; }
        }

        /* Link underline animation */
        .link-underline { position: relative; }
        .link-underline::after {
            content: ''; position: absolute; left: 0; bottom: -2px;
            width: 0; height: 1.5px;
            background: var(--cand-red);
            transition: width .35s cubic-bezier(.2,.8,.2,1);
        }
        .link-underline:hover::after { width: 100%; }

        /* Animated emblem glow */
        @keyframes glowFloat {
            0%, 100% { filter: drop-shadow(0 0 0 rgba(254,212,42,0)); }
            50%      { filter: drop-shadow(0 0 18px rgba(254,212,42,.5)); }
        }
        .glow-float { animation: glowFloat 4s ease-in-out infinite; }

        /* Card flicker entrance (for grids) */
        @keyframes cardFlicker {
            0%   { opacity: 0; transform: translateY(20px); }
            60%  { opacity: 1; }
            100% { opacity: 1; transform: translateY(0); }
        }

        /* Stat number */
        .stat-num-pro {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            color: var(--cand-red-dark);
            font-weight: 800;
            font-feature-settings: "tnum";
            letter-spacing: -0.045em;
        }

        /* ============================
           ARTICLE PROSE — Plus Jakarta Sans + Lora for blockquote
           ============================ */
        .prose-vn { color: #0f172a; font-size: 1.05rem; line-height: 1.75; font-weight: 400; }
        .prose-vn h2 { font-family: 'Plus Jakarta Sans', 'Be Vietnam Pro', sans-serif; font-size: 1.55rem; font-weight: 700; color: #020617; margin: 1.8rem 0 .7rem; line-height: 1.25; letter-spacing: -0.02em; }
        .prose-vn h3 { font-family: 'Plus Jakarta Sans', 'Be Vietnam Pro', sans-serif; font-size: 1.2rem; color: #020617; font-weight: 700; margin: 1.4rem 0 .6rem; letter-spacing: -0.015em; }
        .prose-vn p { margin-bottom: 1rem; }
        .prose-vn a { color: var(--cand-red); font-weight: 500; text-decoration: underline; text-underline-offset: 3px; text-decoration-thickness: 1px; }
        .prose-vn ul { list-style: none; padding-left: 0; margin-bottom: 1rem; }
        .prose-vn ul li { padding-left: 1.4rem; position: relative; margin-bottom: .5rem; }
        .prose-vn ul li::before {
            content: ''; position: absolute; left: 0; top: .65rem;
            width: 6px; height: 6px; background: var(--cand-red); border-radius: 50%;
        }
        .prose-vn blockquote {
            border-left: 3px solid var(--cand-red);
            padding: 1rem 1.4rem;
            margin: 1.4rem 0;
            font-family: 'Be Vietnam Pro', sans-serif;
            font-size: 1.05rem;
            font-weight: 500;
            color: var(--cand-navy);
            line-height: 1.6;
            background: var(--cand-cream);
        }

        /* Breadcrumb */
        .crumb { font-size: 13px; color: var(--cand-inkSoft); }
        .crumb a { color: var(--cand-navy); }
        .crumb a:hover { color: var(--cand-red); }
        .crumb i.sep { color: var(--cand-line); margin: 0 .55rem; font-size: 9px; }

        /* Form */
        .form-input {
            width: 100%;
            padding: .9rem 1.1rem;
            background: #fff;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            font-size: 14px;
            color: #0f172a;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-input:focus {
            outline: none;
            border-color: var(--cand-red);
            box-shadow: 0 0 0 3px rgba(168,7,26,.1);
        }
        .form-input::placeholder { color: #94a3b8; }
        .form-label {
            display: block;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: var(--cand-navy);
            margin-bottom: .55rem;
        }

        /* Pagination */
        .pagination-pro nav span[aria-current="page"] span,
        .pagination-pro nav .bg-white { background: var(--cand-red) !important; color: #fff !important; border-color: var(--cand-red) !important; }
        .pagination-pro nav { gap: 4px; }

        /* CAND Emblem */
        .cand-emblem { display: block; }
        .cand-emblem-animate .cand-rays { animation: rayPulse 3s ease-in-out infinite; transform-origin: 100px 100px; }
        .cand-emblem-animate .cand-star { animation: starPulse 4s ease-in-out infinite; transform-origin: 100px 100px; }
        @keyframes rayPulse {
            0%, 100% { transform: scale(1); opacity: .25; }
            50% { transform: scale(1.05); opacity: .5; }
        }
        @keyframes starPulse {
            0%, 100% { filter: drop-shadow(0 0 4px rgba(254,212,42,.4)); }
            50% { filter: drop-shadow(0 0 14px rgba(254,212,42,.85)); }
        }

        /* Section utilities */
        .section { position: relative; }
        .section-cream { background: linear-gradient(180deg, transparent, var(--cand-cream) 20%, var(--cand-cream) 80%, transparent); }

        /* Compatibility (giữ tương thích với view cũ) */
        .glass { background: #fff; border: 1px solid var(--cand-line); }
        .glass-strong { background: #fff; border: 1px solid var(--cand-line); }
        .chip {
            display: inline-flex; align-items: center; gap: .5rem;
            padding: .35rem .9rem;
            font-size: .72rem; letter-spacing: .15em; text-transform: uppercase;
            background: var(--cand-cream);
            color: var(--cand-red);
            font-weight: 700;
            border: 1px solid var(--cand-line);
        }
        .tilt-card { transition: transform .35s cubic-bezier(.2,.8,.2,1), box-shadow .35s; }
        .tilt-card:hover { transform: translateY(-4px); box-shadow: 0 24px 40px -20px rgba(14,27,48,.22); }
        .tilt-card .tilt-inner { transition: transform .3s ease; }
        .shine { position: relative; overflow: hidden; }

        /* Footer */
        .site-footer {
            background:
                linear-gradient(180deg, #0e1b30 0%, #06101e 100%);
            color: rgba(255,255,255,.78);
            position: relative;
            overflow: hidden;
        }
        .site-footer::before {
            content: ''; position: absolute; inset: 0;
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='80' height='80'><path d='M40 8 L46 28 L66 28 L50 40 L56 60 L40 48 L24 60 L30 40 L14 28 L34 28 Z' fill='none' stroke='%23c79a2a' stroke-width='.6' opacity='.18'/></svg>");
            background-size: 110px 110px;
            opacity: .5;
            pointer-events: none;
        }
        .site-footer h5 {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            font-size: 13px; font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--cand-gold-light);
            margin-bottom: 1rem;
            position: relative;
            display: inline-block;
            padding-bottom: .5rem;
        }
        .site-footer h5::after {
            content: ''; position: absolute; left: 0; bottom: 0;
            width: 30px; height: 2px; background: var(--cand-gold);
        }
        .site-footer a:hover { color: var(--cand-gold-light); }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 12px; }
        ::-webkit-scrollbar-track { background: var(--cand-cream2); }
        ::-webkit-scrollbar-thumb { background: var(--cand-navyLight); border-radius: 0; }
        ::-webkit-scrollbar-thumb:hover { background: var(--cand-navy); }

        ::selection { background: var(--cand-gold); color: var(--cand-navy); }

        /* ============================
           ACCESSIBILITY TOOLBAR
           ============================ */
        .a11y-toolbar {
            position: fixed; right: 14px; bottom: 14px; z-index: 70;
            display: flex; flex-direction: column; gap: 6px;
        }
        .a11y-btn {
            width: 44px; height: 44px;
            display: grid; place-items: center;
            background: #fff;
            color: var(--cand-navy);
            border: 1px solid var(--cand-line);
            border-radius: 999px;
            box-shadow: 0 4px 14px -4px rgba(15,23,42,.18);
            cursor: pointer;
            transition: all .2s;
            font-size: 14px;
            font-weight: 700;
        }
        .a11y-btn:hover { background: var(--cand-red); color: #fff; border-color: var(--cand-red); transform: translateY(-2px); }
        .a11y-btn.active { background: var(--cand-red); color: #fff; border-color: var(--cand-red); }
        .a11y-toolbar-toggle {
            background: var(--cand-red); color: #fff; border: 0;
            box-shadow: 0 6px 20px -4px rgba(168,7,26,.55);
        }
        .a11y-panel { display: none; flex-direction: column; gap: 6px; }
        .a11y-toolbar.open .a11y-panel { display: flex; }

        /* High contrast mode */
        body.a11y-contrast {
            --cand-paper: #000 !important;
            --cand-cream: #1a1a1a !important;
            --cand-section-alt: #000 !important;
            --cand-ink: #fff !important;
            --cand-ink-strong: #fff !important;
            --cand-ink-soft: #ffeb3b !important;
            --cand-ink-mute: #ffeb3b !important;
            --cand-line: #ffeb3b !important;
            --cand-line-soft: #555 !important;
            background: #000 !important;
            color: #fff !important;
        }
        body.a11y-contrast a { color: #ffeb3b !important; }
        body.a11y-contrast .ed-card,
        body.a11y-contrast .news-card,
        body.a11y-contrast .leader-card { background: #000 !important; border-color: #ffeb3b !important; color: #fff !important; }
        body.a11y-contrast img { filter: grayscale(20%); }
        body.a11y-contrast .section-cream,
        body.a11y-contrast .section-white { background: #000 !important; }
        body.a11y-contrast .section-cream::before { display: none; }

        /* Reading mode highlight */
        .a11y-reading { background: #fff59d !important; outline: 2px solid var(--cand-red) !important; }

        @media print {
            .a11y-toolbar, header, footer, .bg-stage { display: none !important; }
            body { background: white !important; color: black !important; }
        }

        /* Reduced motion */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
        }

        /* ============================
           MOBILE OPTIMIZATIONS
           ============================ */
        /* Form inputs ≥ 16px chống iOS zoom */
        input, select, textarea, button { font-size: 16px; }
        @media (min-width: 640px) {
            input, select, textarea { font-size: 14px; }
        }

        /* Touch targets ≥ 44x44 */
        a, button, .nav-link, [role="button"] { min-height: 1px; }
        @media (max-width: 768px) {
            .btn-primary, .btn-secondary, .btn-gold-outline,
            button[type="submit"], button[type="button"] {
                min-height: 44px;
                padding-top: .9rem;
                padding-bottom: .9rem;
            }
        }

        /* Tablet */
        @media (max-width: 1024px) {
            .max-w-\[1320px\] { max-width: 100% !important; }
        }

        /* Small phone (< 640px) */
        @media (max-width: 640px) {
            body { font-size: 15px; }

            /* Emergency band gọn */
            .emergency-band { font-size: 11px; padding: 4px 0; }
            .emergency-band > div { gap: 4px; }
            .emergency-band .star-divider { margin: 0 4px; }

            /* Header gọn */
            .site-header .crest-mini { width: 42px; height: 42px; }
            .site-header .crest-mini i { font-size: 18px; }
            .site-header .font-display { font-size: 18px; }

            /* Hero */
            .hero-cinematic { padding-top: 1.5rem !important; padding-bottom: 1.5rem !important; }
            .hero-content { gap: 1.5rem !important; }
            .hero-headline { font-size: 1.85rem !important; line-height: 1.05 !important; letter-spacing: -0.01em; }
            .hero-content .font-cormorant { font-size: 1rem !important; line-height: 1.55 !important; }
            .hero-emblem-wrap { transform: scale(.7); }
            .hero-ribbon { font-size: 9.5px !important; padding: .25rem .65rem !important; }

            /* Section spacing */
            section { padding-top: 2.5rem; padding-bottom: 2.5rem; }
            .section-title { font-size: 1.85rem !important; line-height: 1.05; }
            .kicker { font-size: 11px; letter-spacing: .18em; }

            /* Stat tile */
            .stat-tile { padding: 1.2rem .5rem !important; }
            .stat-num-pro { font-size: 2.25rem !important; }

            /* Cards */
            .ed-card { border-radius: 6px; }
            .news-card { border-radius: 6px; }
            .ed-card .card-padded, .ed-card.card-padded { padding: 1rem !important; }

            /* Footer */
            .site-footer { margin-top: 3rem !important; padding-top: 2rem !important; padding-bottom: 1rem !important; }
            .site-footer h5 { font-size: 12px; margin-bottom: .5rem; }
            .site-footer .py-16 { padding-top: 2rem !important; padding-bottom: 2rem !important; }

            /* Visitor counter strip - wrap nicely */
            .site-footer .text-\[11px\] { font-size: 10px !important; letter-spacing: .12em !important; }

            /* Accessibility toolbar nhỏ hơn */
            .a11y-toolbar { right: 8px; bottom: 8px; gap: 4px; }
            .a11y-btn { width: 38px; height: 38px; font-size: 13px; }

            /* Prose body trên mobile */
            .prose-vn { font-size: 1rem; line-height: 1.75; }
            .prose-vn h2 { font-size: 1.4rem; }
            .prose-vn h3 { font-size: 1.15rem; }
            .prose-vn p:first-of-type::first-letter { font-size: 3rem; padding: 0.3rem 0.5rem 0 0; }
            .prose-vn blockquote { font-size: 1.1rem; padding: .8rem 1rem; }

            /* Page hero gọn */
            section.section-cream .py-10 { padding-top: 1.5rem !important; padding-bottom: 1.5rem !important; }
            section.section-cream h1 { font-size: 2rem !important; }

            /* Crumb wrap */
            .crumb { flex-wrap: wrap; gap: .25rem 0; font-size: 12px; }
            .crumb i.sep { margin: 0 .35rem; }

            /* Cat tag gọn */
            .cat-tag { font-size: 9.5px; padding: .2rem .55rem; letter-spacing: .1em; }

            /* Form input rộng full */
            .form-input { padding: .75rem .9rem; }

            /* Marquee chậm + nhỏ hơn */
            .marquee-track { animation-duration: 35s; }
            .hotline-pill { padding: .35rem .7rem; font-size: 10px; }
            .hotline-pill::after { border-width: 13px 0 13px 8px; }
        }

        /* iOS safe area */
        @supports (padding: max(0px)) {
            .a11y-toolbar { right: max(8px, env(safe-area-inset-right)); bottom: max(8px, env(safe-area-inset-bottom)); }
        }

        /* Tables responsive — chuyển thành card khi mobile */
        @media (max-width: 768px) {
            .table-responsive-cards thead { display: none; }
            .table-responsive-cards tbody tr {
                display: block;
                padding: .9rem 1rem;
                border-bottom: 1px solid var(--cand-line);
                background: #fff;
            }
            .table-responsive-cards tbody tr:nth-child(odd) { background: #fafafa; }
            .table-responsive-cards tbody td {
                display: flex; justify-content: space-between; gap: 1rem;
                padding: .35rem 0;
                border: 0;
                text-align: right;
                white-space: normal !important;
            }
            .table-responsive-cards tbody td::before {
                content: attr(data-label);
                font-weight: 700;
                font-size: 11px;
                text-transform: uppercase;
                letter-spacing: .08em;
                color: var(--cand-ink-soft);
                text-align: left;
            }
            .table-responsive-cards tbody td:not([data-label]) { padding-top: .8rem; }
        }

    </style>
    @endverbatim
    @yield('extra_css')
</head>
<body>

    {{-- ============= CURSOR TRAIL (desktop only) ============= --}}
    <div class="trail-dot t1" aria-hidden="true"></div>
    <div class="trail-dot t2" aria-hidden="true"></div>
    <div class="trail-dot t3" aria-hidden="true"></div>
    <div class="trail-dot t4" aria-hidden="true"></div>
    <div class="trail-dot t5" aria-hidden="true"></div>
    <div class="trail-dot t6" aria-hidden="true"></div>
    <div class="trail-dot t7" aria-hidden="true"></div>
    <div class="trail-dot t8" aria-hidden="true"></div>

    {{-- ============= LOADING SCREEN (first paint) ============= --}}
    <div id="siteLoader" aria-hidden="true">
        <div class="sl-bg"></div>
        <div class="sl-mesh"></div>
        <div class="sl-center">
            <div class="sl-orbit"><span></span><span></span></div>
            <img class="sl-emblem" src="/images/emblem/cand-emblem.svg" alt="">
            <div class="sl-wordmark">
                <span class="sl-w-line sl-w-l1">BỘ CÔNG AN</span>
                <span class="sl-w-line sl-w-l2">NƯỚC CỘNG HOÀ XÃ HỘI CHỦ NGHĨA VIỆT NAM</span>
            </div>
            <div class="sl-progress"><span class="sl-progress-bar"></span></div>
        </div>
    </div>

    {{-- ============= SCROLL PROGRESS + PAGE TRANSITION ============= --}}
    <div id="scrollProgress" aria-hidden="true"></div>
    <div id="pageTransition" aria-hidden="true">
        <span class="pt-bar"></span>
        <span class="pt-bar"></span>
        <img class="pt-emblem" src="/images/emblem/cand-emblem.svg" alt="">
    </div>
    <button id="backToTop" aria-label="Lên đầu trang" type="button"><i class="fa-solid fa-arrow-up"></i></button>

    {{-- ============= 3D ANIMATED BACKGROUND ============= --}}
    <div id="vantaBg" aria-hidden="true"></div>
    <div class="bg-stage" aria-hidden="true">
        <div class="bg-mesh">
            <div class="bg-mesh-blob m1"></div>
            <div class="bg-mesh-blob m2"></div>
            <div class="bg-mesh-blob m3"></div>
            <div class="bg-mesh-blob m4"></div>
        </div>
        <div class="bg-particles" id="bgParticles"></div>
    </div>
    <div class="bg-grain-overlay" aria-hidden="true"></div>

    {{-- ============= EMERGENCY BAND ============= --}}
    <div class="emergency-band">
        <div class="max-w-[1320px] mx-auto px-4 py-2 flex flex-wrap items-center justify-between gap-2 relative">
            <div class="flex items-center gap-1 flex-wrap">
                <span class="font-semibold tracking-wider"><i class="fa-solid fa-calendar-day mr-1.5"></i>{{ now()->translatedFormat('l, d/m/Y') }}</span>
                <span class="star-divider"></span>
                <span class="hidden md:inline"><i class="fa-solid fa-location-dot mr-1.5"></i>{{ $globalSettings['address'] ?? '44 Yết Kiêu, Cửa Nam, Hà Nội' }}</span>
            </div>
            <div class="flex items-center gap-1 flex-wrap">
                <a href="tel:113" class="font-semibold tracking-wider"><i class="fa-solid fa-phone-volume mr-1.5"></i>Khẩn cấp <strong>113</strong></a>
                <span class="star-divider"></span>
                <a href="tel:114" class="hidden sm:inline">PCCC <strong>114</strong></a>
                <span class="hidden sm:inline star-divider"></span>
                <a href="mailto:{{ $globalSettings['email'] ?? 'bandoc@mps.gov.vn' }}" class="hidden md:inline"><i class="fa-solid fa-envelope mr-1.5"></i>{{ $globalSettings['email'] ?? 'bandoc@mps.gov.vn' }}</a>
            </div>
        </div>
    </div>

    {{-- ============= HEADER ============= --}}
    <header id="site-header" class="site-header sticky top-0 z-50">
        <div class="max-w-[1320px] mx-auto px-4">
            <div class="flex items-center justify-between gap-6 py-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
                    <div class="shrink-0 transition-transform duration-500 group-hover:-rotate-12 group-hover:scale-105">
                        @include('partials.cand-emblem', ['size' => 54, 'animate' => true, 'showText' => false])
                    </div>
                    <div class="leading-tight">
                        <div class="text-[10px] uppercase tracking-widest3 font-bold text-cand-red">Cộng hoà Xã hội Chủ nghĩa Việt Nam</div>
                        <div class="font-display text-[26px] text-cand-navy leading-none mt-0.5">Bộ Công an</div>
                        <div class="text-[10.5px] text-cand-inkSoft mt-0.5 italic">Cổng thông tin điện tử chính thức</div>
                    </div>
                </a>

                <div class="hidden lg:flex items-center gap-3">
                    <form action="{{ route('search') }}" method="GET" class="relative">
                        <input name="q" value="{{ request('q') }}" placeholder="Tìm kiếm tin tức, văn bản…"
                               class="pl-10 pr-4 py-2.5 bg-white border border-cand-line rounded-sm text-sm w-64 focus:outline-none focus:border-cand-red transition">
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-cand-inkSoft text-sm"></i>
                    </form>
                    <a href="https://dichvucong.bocongan.gov.vn" target="_blank" rel="noopener" class="btn-primary">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i> DV công
                    </a>

                    @auth
                        <div class="relative" x-data="{ open: false }" onclick="event.stopPropagation()">
                            <button id="userMenuBtn" class="flex items-center gap-2.5 pl-2 pr-3 py-1.5 rounded-sm border border-cand-line hover:border-cand-red bg-white transition">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-cand-red to-cand-redDark grid place-items-center text-white font-bold text-xs">
                                    {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <div class="leading-tight text-left">
                                    <div class="text-xs font-bold text-cand-ink line-clamp-1">{{ auth()->user()->name }}</div>
                                    <div class="text-[10px] text-cand-inkSoft uppercase tracking-wider">{{ auth()->user()->is_admin ? 'Quản trị viên' : 'Người dùng' }}</div>
                                </div>
                                <i class="fa-solid fa-chevron-down text-[10px] text-cand-inkSoft"></i>
                            </button>
                            <div id="userMenu" class="hidden absolute right-0 top-full mt-2 w-60 bg-white border border-cand-line shadow-lg rounded-sm overflow-hidden z-50">
                                <div class="px-4 py-3 bg-cand-cream border-b border-cand-line">
                                    <div class="text-sm font-bold text-cand-ink">{{ auth()->user()->name }}</div>
                                    <div class="text-xs text-cand-inkSoft mt-0.5">{{ auth()->user()->email }}</div>
                                </div>
                                @if(auth()->user()->is_admin)
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm hover:bg-cand-cream transition">
                                    <i class="fa-solid fa-gauge-high w-4 text-cand-red"></i>
                                    <span class="text-cand-ink font-medium">Bảng quản trị</span>
                                </a>
                                <a href="{{ route('admin.posts.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm hover:bg-cand-cream transition">
                                    <i class="fa-solid fa-newspaper w-4 text-cand-red"></i>
                                    <span class="text-cand-ink font-medium">Quản lý bài viết</span>
                                </a>
                                <div class="border-t border-cand-line"></div>
                                @endif
                                <form method="POST" action="{{ route('logout') }}" class="block">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm hover:bg-rose-50 transition text-left">
                                        <i class="fa-solid fa-arrow-right-from-bracket w-4 text-rose-600"></i>
                                        <span class="text-rose-700 font-medium">Đăng xuất</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn-secondary">
                            <i class="fa-solid fa-right-to-bracket"></i> Đăng nhập
                        </a>
                    @endauth
                </div>

                <button id="menuBtn" class="lg:hidden text-cand-navy text-2xl" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileOffcanvas" aria-controls="mobileOffcanvas" aria-label="Mở menu"><i class="fa-solid fa-bars"></i></button>
            </div>
        </div>

        <nav class="border-t border-cand-line bg-white/60">
            <div class="max-w-[1320px] mx-auto px-4">
                @php($cur = request()->route()?->getName())
                <ul class="hidden lg:flex items-center gap-7">
                    <li><a href="{{ route('home') }}" class="nav-link {{ $cur === 'home' ? 'active' : '' }}">TRANG CHỦ</a></li>
                    <li><a href="{{ route('about') }}" class="nav-link {{ $cur === 'about' ? 'active' : '' }}">GIỚI THIỆU</a></li>
                    <li><a href="{{ route('posts.index') }}" class="nav-link {{ str_starts_with((string)$cur, 'posts.') || str_starts_with((string)$cur, 'categories.') ? 'active' : '' }}">TIN TỨC</a></li>
                    <li><a href="{{ route('documents.index') }}" class="nav-link {{ str_starts_with((string)$cur, 'documents.') ? 'active' : '' }}">VĂN BẢN</a></li>
                    <li><a href="{{ route('services') }}" class="nav-link {{ $cur === 'services' ? 'active' : '' }}">DỊCH VỤ CÔNG</a></li>
                    <li><a href="{{ route('departments') }}" class="nav-link {{ $cur === 'departments' ? 'active' : '' }}">ĐƠN VỊ</a></li>
                    <li><a href="{{ route('crime-reports.create') }}" class="nav-link text-cand-red {{ str_starts_with((string)$cur, 'crime-reports.') ? 'active' : '' }}"><i class="fa-solid fa-bullhorn text-xs mr-1"></i>TỐ GIÁC</a></li>
                    <li><a href="{{ route('contact') }}" class="nav-link {{ $cur === 'contact' ? 'active' : '' }}">LIÊN HỆ</a></li>
                </ul>
            </div>
        </nav>

    </header>

    {{-- ============= BOOTSTRAP OFFCANVAS MOBILE NAV ============= --}}
    @php($cur = request()->route()?->getName())
    <div class="offcanvas offcanvas-end" tabindex="-1" id="mobileOffcanvas" aria-labelledby="mobileOffcanvasLabel" style="width: 320px; max-width: 90vw;">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title d-flex align-items-center gap-2" id="mobileOffcanvasLabel">
                <img src="/images/emblem/cand-emblem.svg" alt="" style="width:32px;height:32px;filter:drop-shadow(0 0 6px rgba(254,212,42,.5));">
                <span>BỘ CÔNG AN</span>
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Đóng"></button>
        </div>
        <div class="offcanvas-body p-0">
            <div class="px-3 pt-3 pb-2">
                <form action="{{ route('search') }}" method="GET">
                    <div class="position-relative">
                        <i class="fa-solid fa-magnifying-glass position-absolute" style="left:12px;top:50%;transform:translateY(-50%);color:rgba(255,255,255,.5);font-size:13px;"></i>
                        <input name="q" value="{{ request('q') }}" placeholder="Tìm kiếm…" class="form-control bg-transparent border-light text-white" style="padding-left:36px;background:rgba(255,255,255,.08)!important;border-color:rgba(255,255,255,.15)!important;color:#fff;">
                    </div>
                </form>
            </div>
            <nav class="px-2 pb-3">
                <a class="nav-link {{ $cur === 'home' ? 'active' : '' }}" href="{{ route('home') }}"><i class="fa-solid fa-house me-2"></i>Trang chủ</a>
                <a class="nav-link {{ $cur === 'about' ? 'active' : '' }}" href="{{ route('about') }}"><i class="fa-solid fa-shield-halved me-2"></i>Giới thiệu</a>
                <a class="nav-link {{ str_starts_with((string)$cur, 'posts.') ? 'active' : '' }}" href="{{ route('posts.index') }}"><i class="fa-solid fa-newspaper me-2"></i>Tin tức</a>
                <a class="nav-link {{ str_starts_with((string)$cur, 'documents.') ? 'active' : '' }}" href="{{ route('documents.index') }}"><i class="fa-solid fa-scroll me-2"></i>Văn bản pháp luật</a>
                <a class="nav-link {{ $cur === 'services' ? 'active' : '' }}" href="{{ route('services') }}"><i class="fa-solid fa-bolt me-2"></i>Dịch vụ công</a>
                <a class="nav-link {{ $cur === 'departments' ? 'active' : '' }}" href="{{ route('departments') }}"><i class="fa-solid fa-sitemap me-2"></i>Đơn vị</a>
                <a class="nav-link" style="color:#fde047!important;border-left-color:#fde047!important;" href="{{ route('crime-reports.create') }}"><i class="fa-solid fa-bullhorn me-2"></i>Tố giác tội phạm</a>
                <a class="nav-link {{ $cur === 'contact' ? 'active' : '' }}" href="{{ route('contact') }}"><i class="fa-solid fa-headset me-2"></i>Liên hệ</a>
            </nav>
            <div class="px-3 py-3 border-top" style="border-color:rgba(255,255,255,.1)!important;">
                @auth
                    @if(auth()->user()->is_admin)
                    <a class="d-block py-2 text-decoration-none" style="color:#fde047;" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-gauge-high me-2"></i>Bảng quản trị</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button type="submit" class="btn btn-link p-2 text-decoration-none w-100 text-start" style="color:#fca5a5;"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Đăng xuất</button>
                    </form>
                @else
                    <a class="d-block py-2 text-decoration-none" style="color:#fde047;font-weight:700;" href="{{ route('login') }}"><i class="fa-solid fa-right-to-bracket me-2"></i>Đăng nhập quản trị</a>
                @endauth
            </div>
        </div>
    </div>

    <main id="mainContent">
        @yield('content')
    </main>

    {{-- ============= ACCESSIBILITY TOOLBAR ============= --}}
    <div class="a11y-toolbar" id="a11yToolbar" role="toolbar" aria-label="Công cụ trợ năng">
        <div class="a11y-panel">
            <button class="a11y-btn" id="a11yIncrease" title="Tăng cỡ chữ" aria-label="Tăng cỡ chữ">A+</button>
            <button class="a11y-btn" id="a11yDecrease" title="Giảm cỡ chữ" aria-label="Giảm cỡ chữ">A-</button>
            <button class="a11y-btn" id="a11yReset" title="Mặc định" aria-label="Khôi phục cỡ chữ"><i class="fa-solid fa-rotate"></i></button>
            <button class="a11y-btn" id="a11yContrast" title="Tương phản cao" aria-label="Bật/tắt chế độ tương phản cao"><i class="fa-solid fa-circle-half-stroke"></i></button>
            <button class="a11y-btn" id="a11yRead" title="Đọc trang" aria-label="Đọc nội dung trang"><i class="fa-solid fa-volume-high"></i></button>
            <button class="a11y-btn" id="a11yPrint" title="In trang" aria-label="In trang"><i class="fa-solid fa-print"></i></button>
        </div>
        <button class="a11y-btn a11y-toolbar-toggle" id="a11yToggle" title="Trợ năng" aria-label="Mở công cụ trợ năng" aria-expanded="false">
            <i class="fa-solid fa-universal-access text-xl"></i>
        </button>
    </div>

    {{-- ============= FOOTER ============= --}}
    <footer class="site-footer mt-20">
        <div class="flag-stripe"></div>
        <div class="max-w-[1320px] mx-auto px-4 py-16 grid md:grid-cols-12 gap-10 relative">
            <div class="md:col-span-5">
                <div class="flex items-start gap-4 mb-5">
                    @include('partials.cand-emblem', ['size' => 90, 'animate' => false])
                    <div>
                        <div class="text-[10px] uppercase tracking-widest3 text-cand-goldLight font-bold">CHXHCN Việt Nam</div>
                        <div class="font-display text-3xl text-white leading-none mt-1">Bộ Công an</div>
                        <p class="text-cand-goldLight text-sm font-medium mt-2 leading-snug">{{ $globalSettings['site_slogan'] ?? 'Vì An ninh Tổ quốc — Vì cuộc sống bình yên của Nhân dân' }}</p>
                    </div>
                </div>
                <div class="mt-6 space-y-2.5 text-sm text-white/75">
                    <div class="flex items-start gap-3"><i class="fa-solid fa-location-dot text-cand-goldLight w-5 mt-1"></i><span>{{ $globalSettings['address'] ?? '44 Yết Kiêu, Cửa Nam, Hà Nội' }}</span></div>
                    <div class="flex items-start gap-3"><i class="fa-solid fa-phone text-cand-goldLight w-5 mt-1"></i><span class="font-mono">{{ $globalSettings['hotline_main'] ?? '069.2342593' }}</span></div>
                    <div class="flex items-start gap-3"><i class="fa-solid fa-envelope text-cand-goldLight w-5 mt-1"></i><span>{{ $globalSettings['email'] ?? 'bandoc@mps.gov.vn' }}</span></div>
                </div>
                <div class="mt-7 flex gap-2">
                    @foreach(['facebook-f','youtube','x-twitter'] as $sn)
                    <a href="#" class="w-10 h-10 grid place-items-center border border-white/15 hover:bg-cand-red hover:border-cand-red transition" aria-label="{{ $sn }}">
                        <i class="fa-brands fa-{{ $sn }} text-white/80"></i>
                    </a>
                    @endforeach
                </div>
            </div>

            <div class="md:col-span-3">
                <h5>Liên kết</h5>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('about') }}" class="text-white/75">Giới thiệu</a></li>
                    <li><a href="{{ route('posts.index') }}" class="text-white/75">Tin tức &amp; Sự kiện</a></li>
                    <li><a href="{{ route('services') }}" class="text-white/75">Dịch vụ công trực tuyến</a></li>
                    <li><a href="{{ route('departments') }}" class="text-white/75">Đơn vị trực thuộc</a></li>
                    <li><a href="{{ route('contact') }}" class="text-white/75">Liên hệ &amp; Phản ánh</a></li>
                </ul>
            </div>

            <div class="md:col-span-4">
                @if(session('newsletter_success'))
                <div class="mb-3 p-3 bg-emerald-500/15 border-l-4 border-emerald-400 text-emerald-200 text-xs">
                    <i class="fa-solid fa-circle-check mr-1"></i>{{ session('newsletter_success') }}
                </div>
                @elseif(session('newsletter_info'))
                <div class="mb-3 p-3 bg-amber-500/15 border-l-4 border-amber-400 text-amber-200 text-xs">
                    <i class="fa-solid fa-circle-info mr-1"></i>{{ session('newsletter_info') }}
                </div>
                @endif

                <h5>Đăng ký nhận tin</h5>
                <p class="text-white/65 text-sm mb-4">Cập nhật tin tức chính thống từ Bộ Công an.</p>
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex gap-2">
                    @csrf
                    <input type="email" name="email" required placeholder="email@example.com" maxlength="160"
                           class="flex-1 px-3 py-2.5 bg-white/10 border border-white/20 text-white placeholder-white/40 rounded text-sm focus:outline-none focus:border-cand-goldLight">
                    <button class="px-4 py-2.5 bg-cand-red hover:bg-cand-redDark text-white rounded text-sm font-bold transition"><i class="fa-solid fa-paper-plane"></i></button>
                </form>

                <h5 class="mt-7">Cổng liên kết</h5>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="https://bocongan.gov.vn" target="_blank" rel="noopener" class="text-white/75"><i class="fa-solid fa-arrow-up-right-from-square text-[10px] mr-2"></i>bocongan.gov.vn</a></li>
                    <li><a href="https://mps.gov.vn" target="_blank" rel="noopener" class="text-white/75"><i class="fa-solid fa-arrow-up-right-from-square text-[10px] mr-2"></i>mps.gov.vn</a></li>
                    <li><a href="https://en.bocongan.gov.vn" target="_blank" rel="noopener" class="text-white/75"><i class="fa-solid fa-arrow-up-right-from-square text-[10px] mr-2"></i>English Portal</a></li>
                    <li><a href="https://dichvucong.bocongan.gov.vn" target="_blank" rel="noopener" class="text-white/75"><i class="fa-solid fa-arrow-up-right-from-square text-[10px] mr-2"></i>Cổng dịch vụ công</a></li>
                    <li><a href="https://vneid.gov.vn" target="_blank" rel="noopener" class="text-white/75"><i class="fa-solid fa-arrow-up-right-from-square text-[10px] mr-2"></i>VNeID — Định danh điện tử</a></li>
                </ul>
            </div>
        </div>

        {{-- Visitor counter strip --}}
        <div class="border-t border-white/10 bg-black/20 relative">
            <div class="max-w-[1320px] mx-auto px-4 py-3 flex flex-wrap items-center justify-center gap-x-6 gap-y-1.5 text-[11px] text-white/65 uppercase tracking-widest">
                <span><i class="fa-solid fa-circle text-emerald-400 text-[6px] mr-1.5"></i><strong class="text-white">{{ number_format($globalVisits['online'] ?? 1) }}</strong> đang online</span>
                <span class="text-white/30">·</span>
                <span><i class="fa-regular fa-eye text-cand-goldLight mr-1.5"></i>Hôm nay: <strong class="text-white font-mono">{{ number_format($globalVisits['today'] ?? 0) }}</strong></span>
                <span class="text-white/30">·</span>
                <span>Tuần: <strong class="text-white font-mono">{{ number_format($globalVisits['week'] ?? 0) }}</strong></span>
                <span class="text-white/30">·</span>
                <span>Tháng: <strong class="text-white font-mono">{{ number_format($globalVisits['month'] ?? 0) }}</strong></span>
                <span class="text-white/30">·</span>
                <span>Tổng: <strong class="text-cand-goldLight font-mono">{{ number_format($globalVisits['total'] ?? 0) }}</strong></span>
            </div>
        </div>

        <div class="border-t border-white/10 relative">
            <div class="max-w-[1320px] mx-auto px-4 py-5 flex flex-col md:flex-row items-center justify-between gap-3 text-xs text-white/55">
                <div>{{ $globalSettings['copyright'] ?? '© 2026 Bộ Công an nước Cộng hoà Xã hội Chủ nghĩa Việt Nam' }}</div>
                <div class="flex items-center gap-2 tracking-widest uppercase">
                    <span>Giấy phép số 50/GP-TTĐT</span>
                    <span class="w-1 h-1 rounded-full bg-cand-goldLight"></span>
                    <a href="{{ url('/sitemap.xml') }}" target="_blank" class="hover:text-cand-goldLight">Sơ đồ trang</a>
                    <span class="w-1 h-1 rounded-full bg-cand-goldLight"></span>
                    <span>Hà Nội</span>
                </div>
            </div>
        </div>
    </footer>

    @verbatim
    <script>
        // Reveal on scroll with stagger
        const io = new IntersectionObserver(entries => {
            entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
        }, { threshold: .12, rootMargin: '0px 0px -40px 0px' });
        document.querySelectorAll('.reveal').forEach(el => io.observe(el));

        // Counter — Spring physics (overshoot then settle)
        const counterIO = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (!e.isIntersecting) return;
                const el = e.target;
                const target = parseInt(el.dataset.counter || '0', 10);
                const dur = 2200; const t0 = performance.now();
                // Spring-like easing: elastic out with small overshoot
                const spring = (p) => {
                    if (p >= 1) return 1;
                    const c = (2 * Math.PI) / 0.85;
                    return Math.pow(2, -10 * p) * Math.sin((p * 10 - 0.75) * c) + 1;
                };
                const step = (t) => {
                    const p = Math.min((t - t0) / dur, 1);
                    const v = spring(p);
                    el.textContent = Math.floor(target * v).toLocaleString('vi-VN');
                    if (p < 1) requestAnimationFrame(step);
                    else el.textContent = target.toLocaleString('vi-VN');
                };
                requestAnimationFrame(step);
                counterIO.unobserve(el);
            });
        }, { threshold: .4 });
        document.querySelectorAll('[data-counter]').forEach(el => counterIO.observe(el));

        // Header shadow
        const header = document.getElementById('site-header');
        if (header) window.addEventListener('scroll', () => header.classList.toggle('scrolled', window.scrollY > 20));

        // Mobile menu now handled by Bootstrap Offcanvas (data-bs-toggle="offcanvas")

        // User dropdown
        const userBtn = document.getElementById('userMenuBtn');
        const userMenu = document.getElementById('userMenu');
        if (userBtn && userMenu) {
            userBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                userMenu.classList.toggle('hidden');
            });
            document.addEventListener('click', (e) => {
                if (!userMenu.contains(e.target) && !userBtn.contains(e.target)) {
                    userMenu.classList.add('hidden');
                }
            });
        }

        // ============= ACCESSIBILITY TOOLBAR =============
        (() => {
            const tb = document.getElementById('a11yToolbar');
            const toggle = document.getElementById('a11yToggle');
            const html = document.documentElement;
            const body = document.body;

            // Restore preferences from localStorage
            const savedFont = parseFloat(localStorage.getItem('a11y-font') || '1');
            html.style.fontSize = (16 * savedFont) + 'px';
            if (localStorage.getItem('a11y-contrast') === '1') body.classList.add('a11y-contrast');

            toggle?.addEventListener('click', () => {
                tb.classList.toggle('open');
                toggle.setAttribute('aria-expanded', tb.classList.contains('open'));
            });

            const setFont = (mult) => {
                const cur = parseFloat(localStorage.getItem('a11y-font') || '1');
                const next = Math.max(0.85, Math.min(1.5, mult === 'reset' ? 1 : cur + mult));
                localStorage.setItem('a11y-font', next);
                html.style.fontSize = (16 * next) + 'px';
            };
            document.getElementById('a11yIncrease')?.addEventListener('click', () => setFont(0.1));
            document.getElementById('a11yDecrease')?.addEventListener('click', () => setFont(-0.1));
            document.getElementById('a11yReset')?.addEventListener('click', () => setFont('reset'));

            document.getElementById('a11yContrast')?.addEventListener('click', (e) => {
                body.classList.toggle('a11y-contrast');
                e.currentTarget.classList.toggle('active');
                localStorage.setItem('a11y-contrast', body.classList.contains('a11y-contrast') ? '1' : '0');
            });

            // Text-to-speech (Web Speech API)
            let speech = null;
            const readBtn = document.getElementById('a11yRead');
            readBtn?.addEventListener('click', () => {
                if (!('speechSynthesis' in window)) {
                    alert('Trình duyệt của bạn không hỗ trợ chức năng đọc văn bản.');
                    return;
                }
                if (speechSynthesis.speaking) {
                    speechSynthesis.cancel();
                    readBtn.classList.remove('active');
                    return;
                }
                const main = document.querySelector('main, article, .prose-vn, [role="main"]') || document.body;
                const text = (main.innerText || '').trim().substring(0, 4000);
                if (!text) return;
                speech = new SpeechSynthesisUtterance(text);
                speech.lang = 'vi-VN';
                speech.rate = 0.95;
                speech.onend = () => readBtn.classList.remove('active');
                speech.onerror = () => readBtn.classList.remove('active');
                readBtn.classList.add('active');
                speechSynthesis.speak(speech);
            });

            document.getElementById('a11yPrint')?.addEventListener('click', () => window.print());
        })();

        // Scroll handler — parallax + progress bar + back-to-top + header
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const progressEl = document.getElementById('scrollProgress');
        const backTopEl  = document.getElementById('backToTop');
        let ticking = false;
        function onScroll() {
            if (ticking) return;
            requestAnimationFrame(() => {
                const y = window.scrollY;
                const max = (document.documentElement.scrollHeight - window.innerHeight) || 1;
                if (progressEl) progressEl.style.width = (y / max * 100).toFixed(1) + '%';
                if (backTopEl)  backTopEl.classList.toggle('show', y > 480);

                if (!reduceMotion) {
                    document.querySelectorAll('.bg-orb').forEach((o, i) => {
                        o.style.transform = `translateY(${y * (0.05 + i * 0.03)}px)`;
                    });
                    document.querySelectorAll('[data-parallax]').forEach(el => {
                        const speed = parseFloat(el.dataset.parallax || '0.15');
                        const rect = el.getBoundingClientRect();
                        const offset = (rect.top + rect.height / 2 - window.innerHeight / 2) * -speed;
                        el.style.setProperty('--parallax-y', offset.toFixed(1) + 'px');
                        el.style.transform = `translate3d(0, ${offset.toFixed(1)}px, 0)`;
                    });
                }
                ticking = false;
            });
            ticking = true;
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        // Back to top
        backTopEl?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' }));

        // 3D tilt cards (legacy .tilt-card class)
        if (!reduceMotion && window.matchMedia('(hover: hover)').matches) {
            const tiltCards = document.querySelectorAll('.tilt-card');
            tiltCards.forEach(card => {
                let rafId = null;
                card.addEventListener('mousemove', (e) => {
                    const r = card.getBoundingClientRect();
                    const x = (e.clientX - r.left) / r.width  - 0.5;
                    const y = (e.clientY - r.top)  / r.height - 0.5;
                    if (rafId) cancelAnimationFrame(rafId);
                    rafId = requestAnimationFrame(() => {
                        card.classList.add('is-tilting');
                        card.style.transform = `perspective(900px) rotateX(${(-y * 6).toFixed(2)}deg) rotateY(${(x * 8).toFixed(2)}deg) translateY(-4px)`;
                    });
                });
                card.addEventListener('mouseleave', () => {
                    card.classList.remove('is-tilting');
                    card.style.transform = '';
                });
            });
        }

        // (Card spotlight + 3D tilt JS removed — hover effect is now pure CSS shine sweep + animated border)

        // Magnetic buttons
        if (!reduceMotion && window.matchMedia('(hover: hover)').matches) {
            document.querySelectorAll('.magnetic').forEach(btn => {
                const inner = btn.querySelector('.magnetic-inner') || btn;
                btn.addEventListener('mousemove', (e) => {
                    const r = btn.getBoundingClientRect();
                    const x = e.clientX - r.left - r.width / 2;
                    const y = e.clientY - r.top  - r.height / 2;
                    btn.style.transform = `translate(${(x * 0.18).toFixed(1)}px, ${(y * 0.18).toFixed(1)}px)`;
                    inner.style.transform = `translate(${(x * 0.1).toFixed(1)}px, ${(y * 0.1).toFixed(1)}px)`;
                });
                btn.addEventListener('mouseleave', () => {
                    btn.style.transform = '';
                    inner.style.transform = '';
                });
            });
        }

        // Page transition on internal-link navigation
        const pt = document.getElementById('pageTransition');
        if (pt && !reduceMotion) {
            // Fade out on page show (for back/forward)
            window.addEventListener('pageshow', () => { pt.classList.remove('in'); pt.classList.remove('out'); });

            document.addEventListener('click', (e) => {
                const a = e.target.closest('a');
                if (!a) return;
                const href = a.getAttribute('href');
                if (!href || href.startsWith('#') || a.target === '_blank' || a.hasAttribute('download')) return;
                if (e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0) return;
                try {
                    const url = new URL(href, location.href);
                    if (url.origin !== location.origin) return;
                    if (url.pathname === location.pathname && url.search === location.search) return;
                } catch { return; }
                e.preventDefault();
                pt.classList.add('in');
                setTimeout(() => { window.location.href = href; }, 580);
            });
        }

        // Stagger reveals — auto-assign delay to siblings in grids marked stagger
        document.querySelectorAll('[data-stagger]').forEach(parent => {
            const step = parseFloat(parent.dataset.stagger || '80'); // ms
            Array.from(parent.children).forEach((child, i) => {
                child.classList.add('reveal');
                child.style.transitionDelay = (i * step) + 'ms';
                io.observe(child);
            });
        });

        // Observe additional reveal variants
        document.querySelectorAll('.reveal-left, .reveal-right, .reveal-scale').forEach(el => io.observe(el));

        // ============================
        // LENIS SMOOTH SCROLL (Awwwards SOTY-grade momentum)
        // ============================
        (() => {
            if (reduceMotion) return;
            if (typeof Lenis === 'undefined') return;
            const lenis = new Lenis({
                duration: 1.2,
                easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                smoothWheel: true,
                wheelMultiplier: 1,
                touchMultiplier: 1.5,
            });
            function raf(time) { lenis.raf(time); requestAnimationFrame(raf); }
            requestAnimationFrame(raf);
            // Expose so other code (back-to-top) can use it
            window.__lenis = lenis;
            // Override back-to-top to use Lenis
            const btt = document.getElementById('backToTop');
            if (btt) {
                btt.replaceWith(btt.cloneNode(true));
                document.getElementById('backToTop').addEventListener('click', () => lenis.scrollTo(0, { duration: 1.5 }));
            }
        })();

        // ============================
        // CURSOR TRAIL — 8 gold dots fading behind cursor (comet effect)
        // ============================
        (() => {
            if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

            const dots = document.querySelectorAll('.trail-dot');
            if (dots.length === 0) return;

            document.documentElement.classList.add('has-trail-cursor');

            // Start offscreen so dots don't flash at center before first mousemove
            let mx = -200, my = -200;
            let hasMoved = false;
            const positions = Array.from(dots).map(() => ({ x: -200, y: -200 }));

            window.addEventListener('mousemove', (e) => {
                mx = e.clientX; my = e.clientY;
                if (!hasMoved) {
                    hasMoved = true;
                    // Snap all dots to cursor on first move to avoid trail from offscreen
                    positions.forEach(p => { p.x = mx; p.y = my; });
                }
            }, { passive: true });

            // Click pulse — briefly scale up dots
            window.addEventListener('mousedown', () => {
                dots.forEach((d, i) => {
                    d.style.transition = 'transform .25s cubic-bezier(.2,.8,.2,1)';
                    d.style.transform = `translate(${positions[i].x}px, ${positions[i].y}px) translate(-50%, -50%) scale(2)`;
                });
            });
            window.addEventListener('mouseup', () => {
                dots.forEach((d) => { d.style.transition = ''; });
            });

            // Hide trail when cursor leaves window
            document.addEventListener('mouseleave', () => dots.forEach(d => d.style.opacity = '0'));
            document.addEventListener('mouseenter', () => {
                dots.forEach(d => d.style.removeProperty('opacity'));
            });

            // Animation loop — first dot follows cursor fast, each subsequent dot follows the previous with lerp
            function trailLoop() {
                if (!hasMoved) { requestAnimationFrame(trailLoop); return; }
                let prevX = mx, prevY = my;
                for (let i = 0; i < dots.length; i++) {
                    const speed = 0.48 - i * 0.04;
                    positions[i].x += (prevX - positions[i].x) * speed;
                    positions[i].y += (prevY - positions[i].y) * speed;
                    dots[i].style.transform = `translate(${positions[i].x.toFixed(1)}px, ${positions[i].y.toFixed(1)}px) translate(-50%, -50%)`;
                    prevX = positions[i].x;
                    prevY = positions[i].y;
                }
                requestAnimationFrame(trailLoop);
            }
            requestAnimationFrame(trailLoop);
        })();

        // ============================
        // TEXT SCRAMBLE — decode effect on section titles
        // ============================
        (() => {
            if (reduceMotion) return;
            const chars = '!<>-_\\/[]{}—=+*^?#________';
            class Scramble {
                constructor(el) { this.el = el; this.original = el.textContent; this.queue = []; this.frame = 0; this.raf = null; }
                run() {
                    const txt = this.original;
                    this.queue = [];
                    for (let i = 0; i < txt.length; i++) {
                        const from = ' ';
                        const to = txt[i];
                        const start = Math.floor(Math.random() * 20);
                        const end = start + Math.floor(Math.random() * 25) + 10;
                        this.queue.push({ from, to, start, end, char: '' });
                    }
                    cancelAnimationFrame(this.raf);
                    this.frame = 0;
                    this.tick();
                    return new Promise(res => this._done = res);
                }
                tick() {
                    let out = '', done = 0;
                    for (let i = 0; i < this.queue.length; i++) {
                        let { from, to, start, end, char } = this.queue[i];
                        if (this.frame >= end) { done++; out += to; }
                        else if (this.frame >= start) {
                            if (!char || Math.random() < 0.28) { char = chars[Math.floor(Math.random() * chars.length)]; this.queue[i].char = char; }
                            out += `<span style="opacity:.55;color:var(--d-gold);">${char}</span>`;
                        } else out += from;
                    }
                    this.el.innerHTML = out;
                    if (done < this.queue.length) {
                        this.raf = requestAnimationFrame(() => { this.frame++; this.tick(); });
                    } else if (this._done) { this.el.textContent = this.original; this._done(); }
                }
            }
            // Apply to text within .dx-title that doesn't have child elements (skip ones with .grad span)
            const scramIO = new IntersectionObserver(entries => {
                entries.forEach(e => {
                    if (!e.isIntersecting) return;
                    const el = e.target;
                    // Find text nodes / simple spans to scramble
                    // Only run on first text node before .grad to keep gradient intact
                    const firstText = Array.from(el.childNodes).find(n => n.nodeType === 3 && n.textContent.trim());
                    const gradSpan = el.querySelector('.grad');
                    if (firstText && gradSpan && firstText.textContent.trim().length > 0) {
                        const wrap = document.createElement('span');
                        wrap.textContent = firstText.textContent;
                        wrap.className = 'text-scramble';
                        firstText.replaceWith(wrap);
                        new Scramble(wrap).run();
                        if (gradSpan && gradSpan.textContent.trim().length > 0 && !gradSpan.dataset.scrambled) {
                            gradSpan.dataset.scrambled = '1';
                            setTimeout(() => new Scramble(gradSpan).run(), 250);
                        }
                    }
                    scramIO.unobserve(el);
                });
            }, { threshold: .5 });
            document.querySelectorAll('.dx-title').forEach(el => scramIO.observe(el));
        })();

        // (img-reveal observer removed — was hiding leader images when not fired reliably)

        // ============================
        // SITE LOADER — hide when ready
        // ============================
        (() => {
            const loader = document.getElementById('siteLoader');
            if (!loader) return;
            const minDuration = reduceMotion ? 0 : 1400; // show min 1.4s for cinematic feel
            const startTime = performance.now();
            const hideLoader = () => {
                const elapsed = performance.now() - startTime;
                const wait = Math.max(0, minDuration - elapsed);
                setTimeout(() => {
                    loader.classList.add('hidden');
                    setTimeout(() => loader.remove(), 800);
                }, wait);
            };
            if (document.readyState === 'complete') hideLoader();
            else window.addEventListener('load', hideLoader);
            // Failsafe: hide after 5s even if load fires late
            setTimeout(() => loader.classList.add('hidden'), 5000);
        })();

        // ============================
        // TEXT REVEAL — wrap words and observe
        // ============================
        (() => {
            const targets = document.querySelectorAll('.section-title, .hero-headline, .text-reveal-auto');
            const wordWrapper = (el) => {
                if (el.dataset.revealed) return;
                el.dataset.revealed = '1';
                el.classList.add('text-reveal');
                // Walk only direct text nodes + preserve children (links, spans)
                const frag = document.createDocumentFragment();
                el.childNodes.forEach(node => {
                    if (node.nodeType === 3) {
                        const words = node.textContent.split(/(\s+)/);
                        words.forEach(w => {
                            if (/^\s+$/.test(w)) {
                                frag.appendChild(document.createTextNode(w));
                            } else if (w.length > 0) {
                                const span = document.createElement('span');
                                span.textContent = w;
                                frag.appendChild(span);
                            }
                        });
                    } else {
                        const wrap = document.createElement('span');
                        wrap.appendChild(node.cloneNode(true));
                        frag.appendChild(wrap);
                    }
                });
                el.innerHTML = '';
                el.appendChild(frag);
            };
            const revealIO = new IntersectionObserver(entries => {
                entries.forEach(e => {
                    if (e.isIntersecting) {
                        e.target.classList.add('in');
                        revealIO.unobserve(e.target);
                    }
                });
            }, { threshold: .25, rootMargin: '0px 0px -8% 0px' });
            targets.forEach(el => {
                if (el.children.length === 0 || el.textContent.length < 80) {
                    try { wordWrapper(el); revealIO.observe(el); } catch (err) {}
                }
            });
        })();


        // ============================
        // FLOATING PARTICLES (gold dust)
        // ============================
        (() => {
            if (reduceMotion) return;
            const wrap = document.getElementById('bgParticles');
            if (!wrap) return;
            const count = window.innerWidth < 768 ? 14 : 28;
            for (let i = 0; i < count; i++) {
                const p = document.createElement('span');
                p.className = 'bg-particle';
                const size = (Math.random() * 2 + 1).toFixed(1);
                p.style.width = size + 'px';
                p.style.height = size + 'px';
                p.style.left = (Math.random() * 100) + '%';
                p.style.animationDuration = (Math.random() * 20 + 18) + 's';
                p.style.animationDelay = (-Math.random() * 30) + 's';
                p.style.opacity = (Math.random() * 0.6 + 0.3).toFixed(2);
                wrap.appendChild(p);
            }
        })();
    </script>
    @endverbatim

    {{-- Bootstrap 5 bundle (includes Popper) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- AOS (Animate on Scroll) --}}
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

    {{-- Lenis smooth scroll (Awwwards-grade momentum) --}}
    <script src="https://cdn.jsdelivr.net/npm/lenis@1.0.42/dist/lenis.min.js"></script>

    @verbatim
    <script>
        // ============================
        // INIT BOOTSTRAP + AOS + SWIPER + GLIGHTBOX
        // ============================
        const reduceMotion2 = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        // AOS init with custom easing
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: reduceMotion2 ? 0 : 900,
                easing: 'ease-out-cubic',
                once: true,
                offset: 60,
                disable: () => reduceMotion2,
            });
        }

        // Bootstrap tooltips init
        if (typeof bootstrap !== 'undefined') {
            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
                new bootstrap.Tooltip(el, { delay: { show: 200, hide: 50 } });
            });
            // Popovers
            document.querySelectorAll('[data-bs-toggle="popover"]').forEach(el => {
                new bootstrap.Popover(el);
            });
        }

        // Auto-show toast if data-autoshow set
        document.querySelectorAll('.toast[data-bs-autoshow="true"]').forEach(t => {
            if (typeof bootstrap !== 'undefined') new bootstrap.Toast(t, { delay: 5000 }).show();
        });
    </script>
    @endverbatim

    @yield('extra_js')

    {{-- Service Worker — PWA offline + asset caching --}}
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(err => console.warn('SW failed', err));
            });
        }
    </script>
</body>
</html>
