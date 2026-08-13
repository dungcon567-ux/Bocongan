@php
    $variant = $variant ?? 'wave-down';
    $color   = $color ?? '#ffffff';
    $bg      = $bg ?? 'transparent';
@endphp
<div class="section-divider" style="background: {{ $bg }};" aria-hidden="true">
    @if($variant === 'diagonal-down')
        <svg viewBox="0 0 1440 80" preserveAspectRatio="none">
            <polygon fill="{{ $color }}" points="0,0 1440,80 1440,0"/>
        </svg>
    @elseif($variant === 'diagonal-up')
        <svg viewBox="0 0 1440 80" preserveAspectRatio="none">
            <polygon fill="{{ $color }}" points="0,80 1440,0 0,0"/>
        </svg>
    @elseif($variant === 'wave-down')
        <svg viewBox="0 0 1440 80" preserveAspectRatio="none">
            <path fill="{{ $color }}" d="M0,32 C320,72 720,8 1440,48 L1440,0 L0,0 Z"/>
        </svg>
    @elseif($variant === 'wave-up')
        <svg viewBox="0 0 1440 80" preserveAspectRatio="none">
            <path fill="{{ $color }}" d="M0,48 C320,8 720,72 1440,32 L1440,80 L0,80 Z"/>
        </svg>
    @elseif($variant === 'tilt-double')
        <svg viewBox="0 0 1440 80" preserveAspectRatio="none">
            <polygon fill="{{ $color }}" opacity=".35" points="0,80 1440,16 1440,80"/>
            <polygon fill="{{ $color }}" points="0,80 1440,42 1440,80"/>
        </svg>
    @elseif($variant === 'mountain')
        <svg viewBox="0 0 1440 80" preserveAspectRatio="none">
            <path fill="{{ $color }}" d="M0,80 L240,20 L480,60 L720,10 L960,55 L1200,15 L1440,50 L1440,80 Z"/>
        </svg>
    @else
        <svg viewBox="0 0 1440 80" preserveAspectRatio="none">
            <path fill="{{ $color }}" d="M0,32 C320,72 720,8 1440,48 L1440,0 L0,0 Z"/>
        </svg>
    @endif
</div>
