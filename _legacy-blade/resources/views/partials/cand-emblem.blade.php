@props(['size' => 200, 'animate' => false, 'showText' => true])

<svg viewBox="0 0 200 200" width="{{ $size }}" height="{{ $size }}"
     xmlns="http://www.w3.org/2000/svg"
     class="cand-emblem {{ $animate ? 'cand-emblem-animate' : '' }}"
     role="img" aria-label="Huy hiệu Bộ Công an Việt Nam">
    <defs>
        <radialGradient id="ce-red" cx="35%" cy="30%" r="80%">
            <stop offset="0%" stop-color="#e9344a"/>
            <stop offset="55%" stop-color="#b80f1f"/>
            <stop offset="100%" stop-color="#4a060e"/>
        </radialGradient>
        <linearGradient id="ce-gold" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#fff5cf"/>
            <stop offset="40%" stop-color="#fed42a"/>
            <stop offset="100%" stop-color="#9d7012"/>
        </linearGradient>
        <linearGradient id="ce-goldRing" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#fed42a"/>
            <stop offset="50%" stop-color="#c79a2a"/>
            <stop offset="100%" stop-color="#7c5c10"/>
        </linearGradient>
        <radialGradient id="ce-glow" cx="50%" cy="50%" r="50%">
            <stop offset="0%" stop-color="#fed42a" stop-opacity=".55"/>
            <stop offset="100%" stop-color="#fed42a" stop-opacity="0"/>
        </radialGradient>
        <filter id="ce-shadow" x="-10%" y="-10%" width="120%" height="120%">
            <feDropShadow dx="0" dy="2" stdDeviation="2" flood-color="#000" flood-opacity=".35"/>
        </filter>
    </defs>

    {{-- Glow halo --}}
    <circle cx="100" cy="100" r="100" fill="url(#ce-glow)"/>

    {{-- Outer gold double ring --}}
    <circle cx="100" cy="100" r="96" fill="none" stroke="url(#ce-goldRing)" stroke-width="1.2" opacity=".95"/>
    <circle cx="100" cy="100" r="91" fill="none" stroke="url(#ce-goldRing)" stroke-width=".6" opacity=".7"/>

    {{-- Red disc --}}
    <circle cx="100" cy="100" r="86" fill="url(#ce-red)" filter="url(#ce-shadow)"/>

    {{-- Inner gold rings --}}
    <circle cx="100" cy="100" r="82" fill="none" stroke="#fed42a" stroke-width=".7" opacity=".55"/>
    <circle cx="100" cy="100" r="64" fill="none" stroke="#fed42a" stroke-width=".5" opacity=".35" stroke-dasharray="1,3"/>

    {{-- Curved text top --}}
    @if($showText)
    <path id="ce-arc-top-{{ $size }}" d="M 30 100 A 70 70 0 0 1 170 100" fill="none"/>
    <text font-family="'DM Serif Display', Georgia, serif" font-size="13.5" letter-spacing="3" fill="#fed42a" font-weight="600">
        <textPath href="#ce-arc-top-{{ $size }}" startOffset="50%" text-anchor="middle">★ BỘ CÔNG AN ★</textPath>
    </text>

    {{-- Curved text bottom --}}
    <path id="ce-arc-bot-{{ $size }}" d="M 38 110 A 65 65 0 0 0 162 110" fill="none"/>
    <text font-family="'Be Vietnam Pro', sans-serif" font-size="7" letter-spacing="3.5" fill="#fed42a" font-weight="600" opacity=".85">
        <textPath href="#ce-arc-bot-{{ $size }}" startOffset="50%" text-anchor="middle">CÔNG AN NHÂN DÂN VIỆT NAM</textPath>
    </text>
    @endif

    {{-- Star rays (subtle) --}}
    <g class="cand-rays" opacity=".25">
        @php $rays = 16; @endphp
        @for($i = 0; $i < $rays; $i++)
            @php $a = $i * (360 / $rays); @endphp
            <line x1="100" y1="48" x2="100" y2="58" stroke="#fed42a" stroke-width="1" transform="rotate({{ $a }} 100 100)"/>
        @endfor
    </g>

    {{-- Central 5-point star --}}
    <g class="cand-star" filter="url(#ce-shadow)">
        <path d="M 100 56 L 110.7 88.4 L 144.7 88.4 L 117.0 108.5 L 127.7 141.0 L 100 121.0 L 72.3 141.0 L 83.0 108.5 L 55.3 88.4 L 89.3 88.4 Z"
              fill="url(#ce-gold)" stroke="#7a0712" stroke-width=".8"/>
        {{-- Highlight on star --}}
        <path d="M 100 56 L 110.7 88.4 L 144.7 88.4 L 117.0 108.5 L 100 92 Z"
              fill="#fff" opacity=".18"/>
    </g>

    {{-- Wreath ornaments (laurel hint) --}}
    <g opacity=".5" stroke="#fed42a" fill="none" stroke-width=".7" stroke-linecap="round">
        <path d="M 52 130 q 8 8 18 6"/>
        <path d="M 50 134 q 4 6 12 7"/>
        <path d="M 148 130 q -8 8 -18 6"/>
        <path d="M 150 134 q -4 6 -12 7"/>
    </g>
</svg>
