@php
    /** @var \App\Models\Leader $leader */
    $tier = $tier ?? 'deputy';
    $size = $size ?? 'sm';

    $parts = preg_split('/\s+/', trim($leader->full_name));
    $initials = '';
    if (count($parts) >= 2) {
        $initials = mb_substr(end($parts), 0, 1) . mb_substr($parts[count($parts) - 2], 0, 1);
    } else {
        $initials = mb_substr($leader->full_name, 0, 2);
    }
    $initials = mb_strtoupper($initials);

    $rank = trim($leader->rank ?? '');
    $stars = match (true) {
        str_contains($rank, 'Đại tướng')   => 4,
        str_contains($rank, 'Thượng tướng') => 3,
        str_contains($rank, 'Trung tướng')  => 2,
        str_contains($rank, 'Thiếu tướng')  => 1,
        default => 1,
    };

    $bg = $tier === 'minister'
        ? ['#7a0712', '#4a060e']
        : ['#0e1b30', '#1e3a8a'];

    $accent = '#fde047';
@endphp

<svg viewBox="0 0 400 500" xmlns="http://www.w3.org/2000/svg" class="leader-svg block w-full h-full" preserveAspectRatio="xMidYMid slice" aria-label="Chân dung {{ $leader->full_name }}">
    <defs>
        <linearGradient id="bg-{{ $leader->id }}" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="{{ $bg[0] }}"/>
            <stop offset="100%" stop-color="{{ $bg[1] }}"/>
        </linearGradient>
        <radialGradient id="glow-{{ $leader->id }}" cx="50%" cy="35%" r="55%">
            <stop offset="0%" stop-color="#ffffff" stop-opacity=".18"/>
            <stop offset="100%" stop-color="#ffffff" stop-opacity="0"/>
        </radialGradient>
        <pattern id="stars-{{ $leader->id }}" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
            <path d="M20 6 L22 14 L30 14 L24 19 L26 27 L20 22 L14 27 L16 19 L10 14 L18 14 Z" fill="{{ $accent }}" opacity=".06"/>
        </pattern>
        <linearGradient id="uniform-{{ $leader->id }}" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#1a1f2c"/>
            <stop offset="100%" stop-color="#0a0d14"/>
        </linearGradient>
        <linearGradient id="shoulder-{{ $leader->id }}" x1="0" y1="0" x2="1" y2="0">
            <stop offset="0%" stop-color="{{ $accent }}"/>
            <stop offset="100%" stop-color="#c79a2a"/>
        </linearGradient>
    </defs>

    {{-- Background --}}
    <rect width="400" height="500" fill="url(#bg-{{ $leader->id }})"/>
    <rect width="400" height="500" fill="url(#stars-{{ $leader->id }})"/>
    <rect width="400" height="500" fill="url(#glow-{{ $leader->id }})"/>

    {{-- Top frame with rank stars --}}
    <g class="lp-stars" opacity=".95">
        @for($i = 0; $i < $stars; $i++)
            @php $cx = 200 + ($i - ($stars - 1) / 2) * 30; @endphp
            <path d="M{{ $cx }} 26 L{{ $cx + 4 }} 38 L{{ $cx + 17 }} 38 L{{ $cx + 6 }} 46 L{{ $cx + 10 }} 58 L{{ $cx }} 50 L{{ $cx - 10 }} 58 L{{ $cx - 6 }} 46 L{{ $cx - 17 }} 38 L{{ $cx - 4 }} 38 Z"
                  fill="{{ $accent }}" stroke="#a37b1a" stroke-width="0.5"/>
        @endfor
    </g>

    {{-- Decorative top line --}}
    <line x1="60" y1="80" x2="340" y2="80" stroke="{{ $accent }}" stroke-width="1" opacity=".4"/>
    <circle cx="200" cy="80" r="3" fill="{{ $accent }}"/>

    {{-- Silhouette: head --}}
    <g class="lp-figure">
        {{-- Hair / hat shadow --}}
        <ellipse cx="200" cy="175" rx="55" ry="18" fill="#0a0d14" opacity=".95"/>
        {{-- Head --}}
        <ellipse cx="200" cy="200" rx="52" ry="62" fill="#e8d5b7"/>
        {{-- Hair top --}}
        <path d="M148 180 Q150 140 200 132 Q250 140 252 180 Q250 165 200 158 Q150 165 148 180 Z" fill="#2a1f15"/>

        {{-- Neck --}}
        <rect x="183" y="250" width="34" height="35" fill="#d4be9a"/>
        <path d="M183 280 L217 280 L218 290 L182 290 Z" fill="#b59c75" opacity=".5"/>

        {{-- Shoulders / uniform jacket --}}
        <path d="M70 500 L70 370 Q70 320 130 305 L180 295 L200 305 L220 295 L270 305 Q330 320 330 370 L330 500 Z" fill="url(#uniform-{{ $leader->id }})"/>

        {{-- Collar --}}
        <path d="M155 305 L200 340 L245 305 L240 295 L200 320 L160 295 Z" fill="#0a0d14"/>
        <path d="M165 308 L200 335 L235 308" stroke="{{ $accent }}" stroke-width="1.2" fill="none" opacity=".7"/>

        {{-- Shoulder boards (cầu vai) with stars --}}
        <rect x="78" y="320" width="55" height="14" rx="2" fill="url(#shoulder-{{ $leader->id }})" transform="rotate(-12 105 327)"/>
        <rect x="267" y="320" width="55" height="14" rx="2" fill="url(#shoulder-{{ $leader->id }})" transform="rotate(12 295 327)"/>

        {{-- Stars on shoulder boards --}}
        @for($i = 0; $i < $stars; $i++)
            <circle cx="{{ 92 + $i * 11 }}" cy="{{ 332 - $i * 2 }}" r="2" fill="#7a0712"/>
            <circle cx="{{ 280 + $i * 11 }}" cy="{{ 322 + $i * 2 }}" r="2" fill="#7a0712"/>
        @endfor

        {{-- Tie / badge area --}}
        <path d="M192 340 L208 340 L210 380 L200 395 L190 380 Z" fill="#7a0712"/>
        <circle cx="200" cy="360" r="6" fill="{{ $accent }}" stroke="#a37b1a" stroke-width="0.8"/>
    </g>

    {{-- Bottom name plate --}}
    <rect x="0" y="430" width="400" height="70" fill="rgba(0,0,0,.55)"/>
    <line x1="30" y1="430" x2="370" y2="430" stroke="{{ $accent }}" stroke-width="1.5"/>
    <text x="200" y="462" text-anchor="middle" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="22" fill="#ffffff" letter-spacing="2">{{ mb_strtoupper($leader->full_name) }}</text>
    <text x="200" y="484" text-anchor="middle" font-family="'Be Vietnam Pro', sans-serif" font-weight="600" font-size="11" fill="{{ $accent }}" letter-spacing="3">{{ mb_strtoupper($leader->rank) }}</text>
</svg>
