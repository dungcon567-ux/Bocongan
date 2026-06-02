@props(['title', 'subtitle' => null, 'breadcrumbs' => [], 'icon' => 'shield-halved'])

<section class="section-cream relative">
    <div class="max-w-[1320px] mx-auto px-4 py-10 md:py-14 relative z-10">
        @if(!empty($breadcrumbs))
        <nav class="crumb flex items-center mb-6 reveal">
            <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i></a>
            @foreach($breadcrumbs as $b)
                <i class="fa-solid fa-chevron-right sep"></i>
                @if(!empty($b['url']))
                    <a href="{{ $b['url'] }}">{{ $b['label'] }}</a>
                @else
                    <span class="text-cand-red font-bold">{{ $b['label'] }}</span>
                @endif
            @endforeach
        </nav>
        @endif

        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 reveal">
            <div class="max-w-3xl">
                <span class="kicker">{{ $subtitle ?? 'Cổng thông tin chính thức' }}</span>
                <h1 class="section-title text-4xl md:text-5xl lg:text-6xl mt-3 leading-none">
                    {!! $title !!}
                </h1>
                <span class="rule-gold"></span>
            </div>
            <div class="hidden md:block">
                <div class="w-20 h-20 grid place-items-center bg-cand-red text-cand-goldLight border border-cand-redDark shadow-[0_8px_20px_-6px_rgba(168,7,26,.45)]">
                    <i class="fa-solid fa-{{ $icon }} text-3xl"></i>
                </div>
            </div>
        </div>
    </div>
</section>
