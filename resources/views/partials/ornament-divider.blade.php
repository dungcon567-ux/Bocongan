@props(['variant' => 'default'])

<div class="ornament-divider {{ $variant === 'compact' ? 'ornament-compact' : '' }}">
    <span class="line"></span>
    <span class="ornament">
        <svg viewBox="0 0 60 24" width="60" height="24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <g fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round">
                <path d="M2 12 H20"/>
                <path d="M58 12 H40"/>
                <circle cx="22" cy="12" r="1.2" fill="currentColor"/>
                <circle cx="38" cy="12" r="1.2" fill="currentColor"/>
                <path d="M30 4 L32.5 10 L39 10 L33.5 14 L35.5 20 L30 16.5 L24.5 20 L26.5 14 L21 10 L27.5 10 Z" fill="currentColor"/>
            </g>
        </svg>
    </span>
    <span class="line"></span>
</div>
