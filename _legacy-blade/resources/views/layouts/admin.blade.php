<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#06080f">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <title>@yield('title', 'Tổng quan') · Quản trị Bộ Công an</title>

    <link rel="icon" type="image/svg+xml" href="/images/emblem/cand-emblem.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- Tailwind v4 via Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Chart.js for dashboard --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    @verbatim
    <style>
        :root {
            --ax-red: #a8071a;
            --ax-red-dark: #7a0712;
            --ax-gold: #fde047;
            --ax-gold-2: #d4a017;
            --ax-bg: #06080f;
            --ax-bg-2: #0d1929;
            --ax-line: rgba(255,255,255,.08);
            --ax-line-hot: rgba(254,212,42,.3);
            --ax-glass: rgba(13,25,41,.6);
            --ax-glass-2: rgba(13,25,41,.85);
            --ax-text: #e2e8f0;
            --ax-text-mute: #94a3b8;
        }
        * { -webkit-tap-highlight-color: transparent; }
        html { background: #06080f; scroll-behavior: smooth; }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            background: transparent;
            color: var(--ax-text);
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
        }

        /* ============================================================
           ANIMATED MESH BACKGROUND
           ============================================================ */
        #axBg {
            position: fixed; inset: 0; z-index: -10;
            pointer-events: none;
            background: linear-gradient(135deg, #06080f 0%, #0a0f1c 50%, #06080f 100%);
            overflow: hidden;
        }
        #axBg::before, #axBg::after {
            content: ''; position: absolute;
            border-radius: 50%; filter: blur(110px);
            will-change: transform;
        }
        #axBg::before {
            width: 600px; height: 600px;
            top: -10%; left: -5%;
            background: radial-gradient(circle, rgba(168,7,26,.45), transparent 70%);
            animation: axBlob1 22s ease-in-out infinite;
        }
        #axBg::after {
            width: 520px; height: 520px;
            bottom: -8%; right: -8%;
            background: radial-gradient(circle, rgba(30,58,138,.4), transparent 70%);
            animation: axBlob2 28s ease-in-out infinite;
        }
        @keyframes axBlob1 {
            0%, 100% { transform: translate(0,0) scale(1); }
            50%      { transform: translate(80px, 60px) scale(1.1); }
        }
        @keyframes axBlob2 {
            0%, 100% { transform: translate(0,0) scale(1); }
            50%      { transform: translate(-100px, -40px) scale(.95); }
        }
        .ax-orb {
            position: fixed;
            width: 480px; height: 480px;
            border-radius: 50%;
            filter: blur(90px);
            top: 30%; left: 40%;
            background: radial-gradient(circle, rgba(254,212,42,.18), transparent 70%);
            animation: axBlob3 30s ease-in-out infinite;
            pointer-events: none;
            z-index: -9;
        }
        @keyframes axBlob3 {
            0%, 100% { transform: translate(0,0); }
            50%      { transform: translate(60px, -80px); }
        }

        /* Grain overlay for texture */
        .ax-grain {
            position: fixed; inset: 0; z-index: 99;
            pointer-events: none;
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='180' height='180'><filter id='g'><feTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='2' stitchTiles='stitch' seed='3'/><feColorMatrix values='0 0 0 0 .9  0 0 0 0 .9  0 0 0 0 .9  0 0 0 .04 0'/></filter><rect width='100%25' height='100%25' filter='url(%23g)'/></svg>");
            mix-blend-mode: overlay;
            opacity: .35;
        }

        /* ============================================================
           SIDEBAR — glass with gold accent
           ============================================================ */
        .sidebar {
            background: rgba(6,8,15,.85);
            backdrop-filter: blur(24px) saturate(140%);
            -webkit-backdrop-filter: blur(24px) saturate(140%);
            border-right: 1px solid var(--ax-line);
            color: var(--ax-text);
        }
        .sidebar-brand {
            border-bottom: 1px solid var(--ax-line);
            padding: 1.4rem 1.25rem;
            display: flex; align-items: center; gap: .9rem;
            position: relative;
        }
        .sidebar-brand img {
            width: 42px; height: 42px;
            filter: drop-shadow(0 0 12px rgba(254,212,42,.55));
            animation: brandPulse 3.5s ease-in-out infinite;
        }
        @keyframes brandPulse {
            0%, 100% { filter: drop-shadow(0 0 12px rgba(254,212,42,.55)); }
            50%      { filter: drop-shadow(0 0 22px rgba(254,212,42,.95)); }
        }
        .sidebar-brand .name {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800; font-size: 1.05rem;
            color: #fff; letter-spacing: -0.01em;
        }
        .sidebar-brand .sub {
            font-size: 10px; color: var(--ax-gold);
            text-transform: uppercase; letter-spacing: .22em;
            font-weight: 700;
            margin-top: 2px;
        }

        .sidebar-section {
            color: rgba(254,212,42,.5);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .25em;
            text-transform: uppercase;
            padding: 1.2rem 1.25rem .5rem;
        }
        .sidebar-link {
            display: flex; align-items: center; gap: .8rem;
            padding: .7rem 1.25rem;
            color: rgba(255,255,255,.78);
            font-size: 14px;
            font-weight: 500;
            transition: color .25s, background .25s;
            border-left: 3px solid transparent;
            position: relative;
            text-decoration: none;
        }
        .sidebar-link i:first-child { width: 20px; text-align: center; color: rgba(255,255,255,.5); transition: color .25s, transform .35s cubic-bezier(.2,.8,.2,1); font-size: 14px; }
        .sidebar-link:hover {
            background: rgba(254,212,42,.06);
            color: #fff;
        }
        .sidebar-link:hover i:first-child { color: var(--ax-gold); transform: scale(1.15); }
        .sidebar-link.active {
            background: linear-gradient(90deg, rgba(168,7,26,.45), transparent);
            color: #fff;
            border-left-color: var(--ax-gold);
            box-shadow: inset 0 0 30px -10px rgba(254,212,42,.2);
        }
        .sidebar-link.active i:first-child { color: var(--ax-gold); }
        .sidebar-link::after {
            content: ''; position: absolute;
            right: 0; top: 50%; transform: translateY(-50%);
            width: 0; height: 60%;
            background: var(--ax-gold);
            border-radius: 4px 0 0 4px;
            transition: width .25s;
            box-shadow: 0 0 12px var(--ax-gold);
        }
        .sidebar-link.active::after { width: 3px; }

        .sidebar-link .badge {
            margin-left: auto;
            background: rgba(255,255,255,.08);
            color: rgba(255,255,255,.85);
            padding: 2px 9px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 700;
            font-family: 'JetBrains Mono', monospace;
            border: 1px solid var(--ax-line);
        }
        .sidebar-link.active .badge {
            background: linear-gradient(180deg, var(--ax-gold), var(--ax-gold-2));
            color: #4a060e;
            border-color: var(--ax-gold-2);
            box-shadow: 0 4px 12px rgba(254,212,42,.3);
        }

        /* ============================================================
           TOPBAR — glass
           ============================================================ */
        .topbar {
            background: rgba(13,25,41,.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--ax-line);
            color: var(--ax-text);
        }
        .topbar .breadcrumb-label {
            font-size: 10px; color: var(--ax-gold);
            text-transform: uppercase; letter-spacing: .25em;
            font-weight: 700;
        }
        .topbar .page-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 1.05rem;
            color: #fff;
            letter-spacing: -0.01em;
        }

        /* ============================================================
           CARDS — glass with spotlight on hover
           ============================================================ */
        .card {
            background: var(--ax-glass);
            border: 1px solid var(--ax-line);
            border-radius: 14px;
            backdrop-filter: blur(20px) saturate(140%);
            -webkit-backdrop-filter: blur(20px) saturate(140%);
            color: var(--ax-text);
            transition: transform .45s cubic-bezier(.2,.8,.2,1), border-color .35s, box-shadow .45s, background .35s;
            position: relative;
            overflow: hidden;
            isolation: isolate;
        }
        /* Shine sweep on card hover */
        .card::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(115deg, transparent 30%, rgba(254,212,42,.16) 48%, rgba(255,255,255,.22) 50%, rgba(254,212,42,.16) 52%, transparent 70%);
            background-size: 250% 100%;
            background-position: 150% 0;
            pointer-events: none;
            transition: background-position .9s cubic-bezier(.2,.8,.2,1);
            z-index: 1;
            mix-blend-mode: screen;
        }
        .card:hover::before { background-position: -50% 0; }
        .card:hover {
            border-color: var(--ax-line-hot);
            background: var(--ax-glass-2);
            box-shadow: 0 26px 60px -20px rgba(0,0,0,.55), 0 0 0 1px rgba(254,212,42,.15);
        }
        .card > * { position: relative; z-index: 2; }
        .card-padded { padding: 1.5rem; }

        /* ============================================================
           KPI — shine sweep + lift (no more 3D tilt)
           ============================================================ */
        .kpi {
            background: var(--ax-glass);
            border: 1px solid var(--ax-line);
            border-radius: 16px;
            padding: 1.4rem 1.4rem 1.5rem;
            backdrop-filter: blur(20px);
            transition: transform .5s cubic-bezier(.2,.8,.2,1), box-shadow .45s, border-color .35s, background .35s;
            position: relative; overflow: hidden;
            isolation: isolate;
            cursor: pointer;
        }
        /* Shine sweep on KPI hover */
        .kpi::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(115deg, transparent 30%, rgba(254,212,42,.2) 48%, rgba(255,255,255,.28) 50%, rgba(254,212,42,.2) 52%, transparent 70%);
            background-size: 250% 100%;
            background-position: 150% 0;
            pointer-events: none;
            transition: background-position 1s cubic-bezier(.2,.8,.2,1);
            z-index: 1;
            mix-blend-mode: screen;
        }
        .kpi:hover::before { background-position: -50% 0; }
        /* Animated gradient border */
        .kpi::after {
            content: ''; position: absolute; inset: 0;
            border-radius: inherit;
            padding: 1.5px;
            background: linear-gradient(90deg, var(--ax-gold), var(--ax-red), var(--ax-gold), var(--ax-red), var(--ax-gold));
            background-size: 300% 100%;
            -webkit-mask: linear-gradient(#000, #000) content-box, linear-gradient(#000, #000);
            mask: linear-gradient(#000, #000) content-box, linear-gradient(#000, #000);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none; opacity: 0;
            transition: opacity .35s ease;
            z-index: 2;
            animation: kpiBorderFlow 3s linear infinite;
        }
        @keyframes kpiBorderFlow { to { background-position: 300% 0; } }
        .kpi:hover::after { opacity: 1; }
        .kpi:hover {
            border-color: transparent;
            background: var(--ax-glass-2);
            transform: translateY(-6px) scale(1.005);
            box-shadow: 0 32px 60px -22px rgba(0,0,0,.6);
        }
        .kpi > * { position: relative; z-index: 3; }
        .kpi-label {
            font-size: 11px; color: var(--ax-gold);
            text-transform: uppercase; letter-spacing: .22em;
            font-weight: 700;
        }
        .kpi-num {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 900;
            font-size: clamp(1.8rem, 3vw, 2.4rem);
            line-height: 1;
            background: linear-gradient(180deg, #fff, var(--ax-gold-2));
            -webkit-background-clip: text; background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.04em;
            margin-top: .55rem;
            font-feature-settings: "tnum";
            filter: drop-shadow(0 4px 12px rgba(254,212,42,.18));
        }
        .kpi-sub {
            font-size: 12px; color: var(--ax-text-mute);
            margin-top: .35rem;
        }
        .kpi-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: grid; place-items: center;
            font-size: 18px;
            background: linear-gradient(135deg, var(--kpi-from, var(--ax-red)), var(--kpi-to, var(--ax-red-dark)));
            color: var(--ax-gold);
            box-shadow: 0 12px 24px -8px var(--kpi-shadow, rgba(168,7,26,.5));
            transition: transform .45s cubic-bezier(.2,.8,.2,1);
        }
        .kpi:hover .kpi-icon { transform: rotate(-8deg) scale(1.08); }

        /* ============================================================
           BUTTONS
           ============================================================ */
        .btn {
            display: inline-flex; align-items: center; gap: .55rem;
            padding: .6rem 1.1rem;
            font-size: 13.5px; font-weight: 600;
            border-radius: 8px;
            border: 1px solid transparent;
            transition: transform .25s cubic-bezier(.2,.8,.2,1), background .25s, color .25s, box-shadow .25s, border-color .25s;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-primary {
            background: linear-gradient(180deg, var(--ax-red), var(--ax-red-dark));
            color: var(--ax-gold);
            border-color: rgba(254,212,42,.25);
            box-shadow: 0 10px 24px -8px rgba(168,7,26,.55);
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 16px 30px -8px rgba(168,7,26,.7); color: #fff; }
        .btn-secondary {
            background: rgba(255,255,255,.05);
            color: #fff;
            border-color: var(--ax-line);
            backdrop-filter: blur(10px);
        }
        .btn-secondary:hover { background: rgba(255,255,255,.1); border-color: var(--ax-line-hot); color: var(--ax-gold); transform: translateY(-2px); }
        .btn-danger {
            background: rgba(220,38,38,.15);
            color: #fca5a5;
            border-color: rgba(220,38,38,.35);
        }
        .btn-danger:hover { background: rgba(220,38,38,.25); color: #fff; transform: translateY(-2px); }
        .btn-ghost {
            color: var(--ax-text-mute);
            background: transparent;
        }
        .btn-ghost:hover { background: rgba(255,255,255,.05); color: var(--ax-gold); }

        /* ============================================================
           FORMS — dark glass
           ============================================================ */
        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: .75rem .95rem;
            background: rgba(13,25,41,.85);
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 10px;
            font-size: 14px;
            color: #fff;
            transition: border-color .2s, box-shadow .2s, background .2s;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }
        .form-select {
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'><path d='M1 1l5 5 5-5' stroke='%23fde047' stroke-width='1.8' fill='none' stroke-linecap='round' stroke-linejoin='round'/></svg>");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 12px 8px;
            padding-right: 2.5rem;
            cursor: pointer;
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none;
            border-color: var(--ax-gold);
            background: rgba(13,25,41,.95);
            box-shadow: 0 0 0 3px rgba(254,212,42,.15);
        }
        .form-input::placeholder, .form-textarea::placeholder { color: rgba(255,255,255,.4); }
        .form-select option { background: var(--ax-bg-2); color: #fff; }
        .form-label {
            display: block; font-size: 11px; font-weight: 700;
            color: var(--ax-gold); margin-bottom: .55rem;
            text-transform: uppercase; letter-spacing: .15em;
        }
        .form-help { font-size: 12px; color: var(--ax-text-mute); margin-top: .35rem; }
        .form-error { font-size: 12px; color: #fca5a5; margin-top: .35rem; }

        /* ============================================================
           TABLE — dark glass
           ============================================================ */
        .table { width: 100%; border-collapse: collapse; }
        .table th {
            text-align: left;
            font-size: 10.5px; font-weight: 800;
            text-transform: uppercase; letter-spacing: .15em;
            color: var(--ax-gold);
            padding: .9rem 1rem;
            border-bottom: 1px solid var(--ax-line);
            background: rgba(0,0,0,.25);
            backdrop-filter: blur(10px);
        }
        .table td {
            padding: 1rem;
            border-bottom: 1px solid var(--ax-line);
            font-size: 14px;
            color: var(--ax-text);
            vertical-align: middle;
        }
        .table tbody tr { transition: background .25s; }
        .table tbody tr:hover { background: rgba(254,212,42,.04); }
        .table tbody tr:last-child td { border-bottom: 0; }
        .table a { color: #fff; text-decoration: none; transition: color .2s; }
        .table a:hover { color: var(--ax-gold); }

        /* ============================================================
           BADGES (status pills)
           ============================================================ */
        .badge {
            display: inline-flex; align-items: center; gap: .3rem;
            padding: .25rem .65rem;
            font-size: 10.5px; font-weight: 700;
            border-radius: 999px;
            line-height: 1.4;
            text-transform: uppercase;
            letter-spacing: .1em;
        }
        .badge-green  { background: rgba(34,197,94,.15); color: #4ade80; border: 1px solid rgba(34,197,94,.35); }
        .badge-red    { background: rgba(220,38,38,.15); color: #fca5a5; border: 1px solid rgba(220,38,38,.35); }
        .badge-yellow { background: rgba(254,212,42,.15); color: var(--ax-gold); border: 1px solid rgba(254,212,42,.35); }
        .badge-blue   { background: rgba(59,130,246,.15); color: #93c5fd; border: 1px solid rgba(59,130,246,.35); }
        .badge-gray   { background: rgba(255,255,255,.06); color: var(--ax-text-mute); border: 1px solid var(--ax-line); }

        /* ============================================================
           TOGGLE — gold accent
           ============================================================ */
        .toggle { position: relative; display: inline-flex; width: 42px; height: 22px; cursor: pointer; }
        .toggle input { display: none; }
        .toggle-slider { width: 100%; height: 100%; background: rgba(255,255,255,.12); border-radius: 999px; transition: background .25s; position: relative; border: 1px solid var(--ax-line); }
        .toggle-slider::after {
            content: ''; position: absolute;
            top: 2px; left: 2px;
            width: 16px; height: 16px;
            background: #fff;
            border-radius: 50%;
            transition: transform .25s, background .25s;
            box-shadow: 0 2px 6px rgba(0,0,0,.5);
        }
        .toggle input:checked + .toggle-slider { background: linear-gradient(180deg, var(--ax-red), var(--ax-red-dark)); border-color: rgba(254,212,42,.35); }
        .toggle input:checked + .toggle-slider::after { transform: translateX(20px); background: var(--ax-gold); box-shadow: 0 0 12px var(--ax-gold); }

        /* ============================================================
           ALERTS
           ============================================================ */
        .alert {
            padding: .9rem 1.1rem;
            border-radius: 10px;
            display: flex; align-items: flex-start; gap: .75rem;
            font-size: 14px;
            margin-bottom: 1rem;
            backdrop-filter: blur(10px);
        }
        .alert-success { background: rgba(34,197,94,.12); color: #86efac; border: 1px solid rgba(34,197,94,.3); }
        .alert-error   { background: rgba(220,38,38,.12); color: #fca5a5; border: 1px solid rgba(220,38,38,.3); }
        .alert-info    { background: rgba(59,130,246,.12); color: #93c5fd; border: 1px solid rgba(59,130,246,.3); }

        /* ============================================================
           USER AVATAR (topbar)
           ============================================================ */
        .user-avatar {
            width: 38px; height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--ax-red), var(--ax-red-dark));
            color: var(--ax-gold);
            display: grid; place-items: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 14px;
            border: 2px solid var(--ax-gold);
            box-shadow: 0 6px 18px -4px rgba(168,7,26,.5), 0 0 0 4px rgba(254,212,42,.05);
        }

        /* ============================================================
           SCROLLBAR
           ============================================================ */
        ::-webkit-scrollbar { width: 10px; height: 10px; }
        ::-webkit-scrollbar-track { background: rgba(0,0,0,.3); }
        ::-webkit-scrollbar-thumb { background: rgba(254,212,42,.2); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(254,212,42,.4); }

        /* ============================================================
           COMPAT SHIM — auto-dark Tailwind slate classes from old views
           Old admin views were light-theme. Remap text/bg to be readable.
           ============================================================ */
        .text-slate-900, .text-slate-800 { color: #fff !important; }
        .text-slate-700              { color: #e2e8f0 !important; }
        .text-slate-600, .text-slate-500 { color: var(--ax-text-mute) !important; }
        .text-slate-400              { color: rgba(255,255,255,.45) !important; }
        .text-slate-300              { color: rgba(255,255,255,.6) !important; }
        .text-rose-600               { color: #fca5a5 !important; }
        .text-emerald-600            { color: #6ee7b7 !important; }
        .text-amber-600              { color: var(--ax-gold) !important; }
        .text-brand-red              { color: var(--ax-gold) !important; }
        .text-brand-navy             { color: #fff !important; }

        .bg-white                    { background: var(--ax-glass) !important; }
        .bg-slate-50                 { background: rgba(255,255,255,.03) !important; color: var(--ax-text); }
        .bg-slate-100                { background: rgba(0,0,0,.2) !important; }
        .bg-rose-50, .bg-rose-100    { background: rgba(168,7,26,.15) !important; }
        .bg-emerald-50               { background: rgba(34,197,94,.12) !important; }
        .bg-amber-50, .bg-yellow-50  { background: rgba(254,212,42,.1) !important; }
        .bg-blue-50, .bg-sky-50      { background: rgba(59,130,246,.12) !important; }
        .bg-purple-50, .bg-violet-50 { background: rgba(124,58,237,.12) !important; }

        .border-slate-100, .border-slate-200, .border-slate-300 { border-color: var(--ax-line) !important; }
        .border-rose-200, .border-rose-300                       { border-color: rgba(168,7,26,.35) !important; }
        .border-emerald-200                                       { border-color: rgba(34,197,94,.35) !important; }
        .border-amber-200, .border-yellow-200                     { border-color: rgba(254,212,42,.35) !important; }

        .divide-slate-100 > * + *, .divide-slate-200 > * + * { border-color: var(--ax-line) !important; }

        /* Common "card-like" classes from old views */
        .card .border-slate-100      { border-color: var(--ax-line) !important; }
        .ring-slate-200, .ring-slate-300 { --tw-ring-color: var(--ax-line) !important; }

        /* Old btn-primary using brand-red bg with white text — now should fit dark */
        .bg-brand-red    { background: linear-gradient(180deg, var(--ax-red), var(--ax-red-dark)) !important; color: var(--ax-gold) !important; }
        .bg-brand-navy   { background: var(--ax-bg-2) !important; }

        /* Strong/bold text inside cards visible */
        .card strong, .card b { color: #fff; }
        td strong, td b { color: #fff; }

        /* iOS form zoom prevent */
        input, select, textarea, button { font-size: 16px; }
        @media (min-width: 640px) {
            input.form-input, select.form-select, textarea.form-textarea { font-size: 14px; }
        }

        /* Mobile sidebar */
        @media (max-width: 1023px) {
            .sidebar {
                position: fixed; top: 0; bottom: 0; left: 0;
                width: 280px; max-width: 85vw; z-index: 50;
                transform: translateX(-100%);
                transition: transform .3s ease-out;
                box-shadow: 8px 0 36px -8px rgba(0,0,0,.65);
            }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay {
                position: fixed; inset: 0;
                background: rgba(6,8,15,.7);
                backdrop-filter: blur(4px);
                z-index: 49;
                display: none;
            }
            .sidebar.open ~ .sidebar-overlay,
            .sidebar.open + .sidebar-overlay { display: block; }
        }

        .table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
        .table-wrap table { min-width: 640px; }

        @media (max-width: 768px) {
            .topbar { padding: 10px 12px !important; }
            .card-padded { padding: 1rem !important; }
            .kpi { padding: 1.1rem; }
            .kpi-num { font-size: 1.6rem !important; }
            .btn { padding: .65rem 1rem; min-height: 40px; }
            .table th { padding: .6rem .65rem; font-size: 10px; }
            .table td { padding: .65rem .65rem; font-size: 13px; }
            main.flex-1 { padding: 14px !important; }
        }

        /* Table card layout on small screens */
        @media (max-width: 640px) {
            .table-cards thead { display: none; }
            .table-cards tbody tr {
                display: block;
                padding: .9rem 1rem;
                border-bottom: 1px solid var(--ax-line);
            }
            .table-cards tbody tr:hover { background: transparent; }
            .table-cards tbody td {
                display: flex; justify-content: space-between; align-items: center;
                gap: 1rem; padding: .4rem 0;
                border: 0; text-align: right;
                white-space: normal;
            }
            .table-cards tbody td::before {
                content: attr(data-label);
                font-weight: 700;
                font-size: 11px;
                text-transform: uppercase;
                letter-spacing: .12em;
                color: var(--ax-gold);
                text-align: left;
                flex-shrink: 0;
            }
            .table-cards tbody td.cell-full {
                display: block; text-align: left;
                padding-bottom: .6rem;
                border-bottom: 1px dashed var(--ax-line);
                margin-bottom: .5rem;
            }
            .table-cards tbody td.cell-full::before { display: block; margin-bottom: .35rem; }
        }
    </style>
    @endverbatim
    @yield('extra_css')
</head>
<body>

{{-- Animated background --}}
<div id="axBg"></div>
<div class="ax-orb"></div>
<div class="ax-grain"></div>

<div class="min-h-screen flex">

    {{-- ============= SIDEBAR ============= --}}
    @php($cur = request()->route()?->getName())
    <aside id="sidebar" class="sidebar w-64 lg:w-64 flex-shrink-0 flex flex-col">
        <div class="sidebar-brand">
            <img src="/images/emblem/cand-emblem.svg" alt="">
            <div>
                <div class="name">Bộ Công an</div>
                <div class="sub">Quản trị</div>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto py-3">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ $cur === 'admin.dashboard' ? 'active' : '' }}">
                <i class="fa-solid fa-gauge-high"></i> Tổng quan
            </a>

            <div class="sidebar-section">Nội dung</div>
            <a href="{{ route('admin.posts.index') }}" class="sidebar-link {{ str_starts_with((string)$cur, 'admin.posts.') ? 'active' : '' }}">
                <i class="fa-solid fa-newspaper"></i> Bài viết
                <span class="badge">{{ $sidebarCounts['posts'] ?? 0 }}</span>
            </a>
            <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ str_starts_with((string)$cur, 'admin.categories.') ? 'active' : '' }}">
                <i class="fa-solid fa-layer-group"></i> Chuyên mục
                <span class="badge">{{ $sidebarCounts['categories'] ?? 0 }}</span>
            </a>
            <a href="{{ route('admin.banners.index') }}" class="sidebar-link {{ str_starts_with((string)$cur, 'admin.banners.') ? 'active' : '' }}">
                <i class="fa-solid fa-images"></i> Banner
                <span class="badge">{{ $sidebarCounts['banners'] ?? 0 }}</span>
            </a>

            <div class="sidebar-section">Tổ chức</div>
            <a href="{{ route('admin.leaders.index') }}" class="sidebar-link {{ str_starts_with((string)$cur, 'admin.leaders.') ? 'active' : '' }}">
                <i class="fa-solid fa-user-tie"></i> Lãnh đạo
                <span class="badge">{{ $sidebarCounts['leaders'] ?? 0 }}</span>
            </a>
            <a href="{{ route('admin.departments.index') }}" class="sidebar-link {{ str_starts_with((string)$cur, 'admin.departments.') ? 'active' : '' }}">
                <i class="fa-solid fa-sitemap"></i> Đơn vị
                <span class="badge">{{ $sidebarCounts['departments'] ?? 0 }}</span>
            </a>

            <div class="sidebar-section">Dịch vụ</div>
            <a href="{{ route('admin.services.index') }}" class="sidebar-link {{ str_starts_with((string)$cur, 'admin.services.') ? 'active' : '' }}">
                <i class="fa-solid fa-bolt"></i> Dịch vụ công
                <span class="badge">{{ $sidebarCounts['services'] ?? 0 }}</span>
            </a>
            <a href="{{ route('admin.hotlines.index') }}" class="sidebar-link {{ str_starts_with((string)$cur, 'admin.hotlines.') ? 'active' : '' }}">
                <i class="fa-solid fa-phone-volume"></i> Đường dây nóng
                <span class="badge">{{ $sidebarCounts['hotlines'] ?? 0 }}</span>
            </a>
            <a href="{{ route('admin.documents.index') }}" class="sidebar-link {{ str_starts_with((string)$cur, 'admin.documents.') ? 'active' : '' }}">
                <i class="fa-solid fa-scroll"></i> Văn bản
                <span class="badge">{{ $sidebarCounts['documents'] ?? 0 }}</span>
            </a>

            <div class="sidebar-section">Tương tác công dân</div>
            <a href="{{ route('admin.crime-reports.index') }}" class="sidebar-link {{ str_starts_with((string)$cur, 'admin.crime-reports.') ? 'active' : '' }}">
                <i class="fa-solid fa-bullhorn"></i> Tố giác tội phạm
                @if(($sidebarCounts['crime_new'] ?? 0) > 0)
                <span class="badge" style="background: linear-gradient(180deg, #dc2626, #991b1b); color: #fff; border-color: #fca5a5; animation: pulse 1.5s ease-in-out infinite;">{{ $sidebarCounts['crime_new'] }} mới</span>
                @else
                <span class="badge">{{ $sidebarCounts['crime_reports'] ?? 0 }}</span>
                @endif
            </a>
            <a href="{{ route('admin.subscribers.index') }}" class="sidebar-link {{ str_starts_with((string)$cur, 'admin.subscribers.') ? 'active' : '' }}">
                <i class="fa-solid fa-envelope-open-text"></i> Đăng ký nhận tin
                <span class="badge">{{ $sidebarCounts['subscribers'] ?? 0 }}</span>
            </a>

            <div class="sidebar-section">Hệ thống</div>
            <a href="{{ route('admin.settings.index') }}" class="sidebar-link {{ str_starts_with((string)$cur, 'admin.settings.') ? 'active' : '' }}">
                <i class="fa-solid fa-gear"></i> Cấu hình
            </a>
            <a href="{{ route('home') }}" target="_blank" class="sidebar-link">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> Xem website
            </a>
        </nav>

        <div class="p-3 border-t" style="border-color: var(--ax-line);">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full sidebar-link rounded-md" style="color: #fca5a5;">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Đăng xuất
                </button>
            </form>
        </div>
    </aside>
    <div class="sidebar-overlay" onclick="document.getElementById('sidebar').classList.remove('open')"></div>

    {{-- ============= MAIN ============= --}}
    <div class="flex-1 flex flex-col min-w-0">

        {{-- Topbar --}}
        <header class="topbar sticky top-0 z-40 px-3 lg:px-6 py-3 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2 md:gap-3 min-w-0 flex-1">
                <button onclick="document.getElementById('sidebar').classList.toggle('open')"
                        class="lg:hidden text-2xl shrink-0 p-1" style="color: var(--ax-gold);" aria-label="Mở menu"><i class="fa-solid fa-bars"></i></button>
                <div class="min-w-0">
                    <div class="breadcrumb-label truncate">@yield('breadcrumb', 'Quản trị')</div>
                    <h1 class="page-title truncate">@yield('page_title', 'Tổng quan')</h1>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" target="_blank" class="hidden md:inline-flex btn btn-ghost text-xs">
                    <i class="fa-solid fa-globe"></i> Xem website
                </a>
                <div class="hidden md:block w-px h-7" style="background: var(--ax-line);"></div>
                <div class="flex items-center gap-2.5">
                    <div class="user-avatar">
                        {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="hidden md:block leading-tight">
                        <div class="text-sm font-semibold" style="color:#fff;">{{ auth()->user()->name }}</div>
                        <div class="text-[11px]" style="color: var(--ax-text-mute);">{{ auth()->user()->email }}</div>
                    </div>
                </div>
            </div>
        </header>

        {{-- Flash messages --}}
        @if(session('success') || session('error'))
        <div class="px-4 lg:px-6 pt-4">
            @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check mt-0.5"></i>
                <div>{{ session('success') }}</div>
            </div>
            @endif
            @if(session('error'))
            <div class="alert alert-error">
                <i class="fa-solid fa-triangle-exclamation mt-0.5"></i>
                <div>{{ session('error') }}</div>
            </div>
            @endif
        </div>
        @endif

        {{-- Page content --}}
        <main class="flex-1 p-4 lg:p-6">
            @yield('content')
        </main>
    </div>
</div>

<style>
@keyframes pulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(220,38,38,.5); }
    50%      { box-shadow: 0 0 0 8px rgba(220,38,38,0); }
}
</style>

@yield('extra_js')

{{-- Admin: counter animation + cursor trail (8 gold dots) --}}
<style>
.trail-dot-a {
    position: fixed; top: 0; left: 0;
    border-radius: 50%; pointer-events: none; z-index: 99998;
    transform: translate(-50%, -50%); will-change: transform;
    mix-blend-mode: screen;
}
.trail-dot-a.t1 { width: 12px; height: 12px; background: #fde047; box-shadow: 0 0 12px #fde047, 0 0 24px rgba(254,212,42,.5); opacity: 1; }
.trail-dot-a.t2 { width: 10px; height: 10px; background: #fde047; box-shadow: 0 0 10px #fde047; opacity: .85; }
.trail-dot-a.t3 { width: 8px;  height: 8px;  background: #ffd970; box-shadow: 0 0 8px #ffd970; opacity: .7; }
.trail-dot-a.t4 { width: 7px;  height: 7px;  background: #ffc760; box-shadow: 0 0 7px #ffc760; opacity: .55; }
.trail-dot-a.t5 { width: 6px;  height: 6px;  background: #ffb845; box-shadow: 0 0 6px #d4a017; opacity: .45; }
.trail-dot-a.t6 { width: 5px;  height: 5px;  background: #ff6b6b; box-shadow: 0 0 5px #ff5a5a; opacity: .35; }
.trail-dot-a.t7 { width: 4px;  height: 4px;  background: #ff5a5a; box-shadow: 0 0 4px #ff3050; opacity: .25; }
.trail-dot-a.t8 { width: 3px;  height: 3px;  background: #ff3050; box-shadow: 0 0 4px #a8071a; opacity: .18; }
</style>
<div class="trail-dot-a t1"></div>
<div class="trail-dot-a t2"></div>
<div class="trail-dot-a t3"></div>
<div class="trail-dot-a t4"></div>
<div class="trail-dot-a t5"></div>
<div class="trail-dot-a t6"></div>
<div class="trail-dot-a t7"></div>
<div class="trail-dot-a t8"></div>
<script>
(() => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    // Number counter animation
    const counterIO = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (!e.isIntersecting) return;
            const el = e.target;
            const target = parseInt(el.dataset.counter || '0', 10);
            const dur = 1800; const t0 = performance.now();
            const step = (t) => {
                const p = Math.min((t - t0) / dur, 1);
                const eased = 1 - Math.pow(1 - p, 4);
                el.textContent = Math.floor(target * eased).toLocaleString('vi-VN');
                if (p < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
            counterIO.unobserve(el);
        });
    }, { threshold: .4 });
    document.querySelectorAll('[data-counter]').forEach(el => counterIO.observe(el));

    // Cursor trail
    if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;
    const dots = document.querySelectorAll('.trail-dot-a');
    if (!dots.length) return;
    let mx = window.innerWidth / 2, my = window.innerHeight / 2;
    const positions = Array.from(dots).map(() => ({ x: mx, y: my }));
    window.addEventListener('mousemove', (e) => { mx = e.clientX; my = e.clientY; }, { passive: true });
    document.addEventListener('mouseleave', () => dots.forEach(d => d.style.opacity = 0));
    document.addEventListener('mouseenter', () => dots.forEach(d => d.style.removeProperty('opacity')));
    function loop() {
        let prevX = mx, prevY = my;
        for (let i = 0; i < dots.length; i++) {
            const speed = 0.45 - i * 0.04;
            positions[i].x += (prevX - positions[i].x) * speed;
            positions[i].y += (prevY - positions[i].y) * speed;
            dots[i].style.transform = `translate(${positions[i].x.toFixed(1)}px, ${positions[i].y.toFixed(1)}px) translate(-50%, -50%)`;
            prevX = positions[i].x; prevY = positions[i].y;
        }
        requestAnimationFrame(loop);
    }
    requestAnimationFrame(loop);
})();
</script>
</body>
</html>
