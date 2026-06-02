@props(['post'])

<article class="news-card reveal flex flex-col h-full">
    <a href="{{ route('posts.show', $post->slug) }}" class="block group flex-1 flex flex-col">
        <div class="news-card-img relative overflow-hidden">
            @if($post->thumbnail)
                <img src="{{ $post->thumbnail }}"
                     alt="{{ $post->title }}"
                     loading="lazy"
                     class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent"></div>
            @else
                <div class="absolute inset-0"
                     style="background: linear-gradient(135deg, {{ $post->category->color ?? '#b80f1f' }}, #0e1b30);">
                    <div class="absolute inset-0 opacity-25"
                         style="background-image: url(&quot;data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40'><path d='M20 4 L23 14 L33 14 L25 20 L28 30 L20 24 L12 30 L15 20 L7 14 L17 14 Z' fill='none' stroke='white' stroke-width='.5'/></svg>&quot;); background-size: 60px 60px;"></div>
                    <i class="fa-solid fa-{{ $post->category->icon ?? 'newspaper' }} absolute right-4 bottom-4 text-white/40 text-5xl"></i>
                </div>
            @endif
            <span class="absolute top-3 left-3 cat-tag z-10" style="background: rgba(255,255,255,.95)">
                <i class="fa-solid fa-{{ $post->category->icon ?? 'newspaper' }}"></i> {{ $post->category->name }}
            </span>
            @if($post->is_hot ?? false)
            <span class="absolute top-3 right-3 z-10 px-2.5 py-1 bg-cand-red text-white text-[10px] uppercase tracking-widest font-bold">
                <i class="fa-solid fa-fire"></i> HOT
            </span>
            @endif
        </div>
        <div class="p-5 flex-1 flex flex-col">
            <div class="text-xs text-cand-inkSoft mb-2.5 font-medium">
                <i class="fa-regular fa-clock mr-1 text-cand-red"></i>{{ $post->published_at?->format('d/m/Y') }}
                <span class="mx-2 text-cand-inkMute">|</span>
                <i class="fa-regular fa-eye mr-1 text-cand-red"></i>{{ number_format($post->views) }}
            </div>
            <h3 class="font-display text-lg text-cand-ink group-hover:text-cand-red transition leading-tight line-clamp-3">
                {{ $post->title }}
            </h3>
            @if($post->excerpt)
            <p class="mt-2 text-sm text-cand-inkSoft line-clamp-2 leading-relaxed">{{ $post->excerpt }}</p>
            @endif
            <div class="mt-auto pt-4 border-t border-cand-lineSoft text-[11px] font-bold uppercase tracking-widest text-cand-red flex items-center gap-2">
                Đọc tiếp <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition"></i>
            </div>
        </div>
    </a>
</article>
