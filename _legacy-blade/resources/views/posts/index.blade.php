@extends('layouts.app')

@section('title', 'Tin tức')

@section('content')

{{-- ============== PAGE HEAD ============== --}}
<section class="dx-section dx-section--narrow" style="padding-top: 5rem; padding-bottom: 2rem;">
    <div class="dx-container">
        <div class="dx-crumb">
            <a href="{{ route('home') }}"><i class="fa-solid fa-house me-1"></i>Trang chủ</a>
            <i class="fa-solid fa-chevron-right sep"></i>
            <span class="dx-grad" style="font-weight: 700;">Tin tức</span>
        </div>
        <div class="dx-head dx-head--left">
            <span class="dx-kicker"><span class="dot"></span> Cập nhật mới nhất</span>
            <h1 class="dx-title">Tin tức <span class="grad">&amp; Sự kiện</span></h1>
            <p class="dx-lead">Tất cả hoạt động chỉ đạo, điều hành, sự kiện quan trọng của Bộ Công an được cập nhật liên tục.</p>
        </div>
    </div>
</section>

{{-- ============== FEATURED CAROUSEL ============== --}}
@if($featured->isNotEmpty())
<section class="dx-section dx-section--narrow" style="padding-top: 0;">
    <div class="dx-container">
        <div class="d-flex align-items-end justify-content-between mb-4">
            <h2 class="dx-title" style="font-size: 1.5rem; margin: 0; display: inline-flex; align-items: center; gap: .75rem;">
                <span style="width: 4px; height: 24px; background: linear-gradient(180deg, var(--d-red), var(--d-gold)); display: inline-block;"></span>
                Nổi bật
            </h2>
        </div>

        <div class="bento-feat">
            @foreach($featured as $i => $p)
            <a href="{{ route('posts.show', $p->slug) }}" class="bf-cell {{ $i === 0 ? 'bf-hero' : '' }}" data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">
                @if($p->thumbnail)
                    <img src="{{ $p->thumbnail }}" alt="{{ $p->title }}" loading="lazy">
                @else
                    <div class="bf-fallback" style="background: linear-gradient(135deg, {{ $p->category->color ?? '#a8071a' }}, #0d1929);">
                        <i class="fa-solid fa-{{ $p->category->icon ?? 'newspaper' }}"></i>
                    </div>
                @endif
                <div class="bf-overlay">
                    <span class="bf-tag"><i class="fa-solid fa-fire"></i> {{ $p->category->name }}</span>
                    <h3 class="bf-title">{{ $p->title }}</h3>
                    @if($i === 0 && $p->excerpt)
                    <p class="bf-excerpt">{{ Str::limit($p->excerpt, 140) }}</p>
                    @endif
                    <div class="bf-meta">
                        <span><i class="fa-regular fa-clock"></i> {{ $p->published_at?->diffForHumans() }}</span>
                        <span><i class="fa-regular fa-eye"></i> {{ number_format($p->views) }}</span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============== ALL POSTS GRID + SIDEBAR ============== --}}
<section class="dx-section" style="padding-top: 2rem;">
    <div class="dx-container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="d-flex align-items-end justify-content-between mb-4">
                    <h2 class="dx-title" style="font-size: 1.5rem; margin: 0; display: inline-flex; align-items: center; gap: .75rem;">
                        <span style="width: 4px; height: 24px; background: linear-gradient(180deg, var(--d-red), var(--d-gold)); display: inline-block;"></span>
                        Tất cả tin tức
                    </h2>
                    <span style="color: var(--d-text-mute); font-size: 13px;">{{ $posts->total() }} bài</span>
                </div>

                @if($posts->isNotEmpty())
                <div class="post-grid">
                    @foreach($posts as $i => $post)
                    <a href="{{ route('posts.show', $post->slug) }}" class="dx-card post-tile" data-aos="fade-up" data-aos-delay="{{ ($i % 4) * 60 }}">
                        <div class="pt-thumb">
                            @if($post->thumbnail)
                                <img src="{{ $post->thumbnail }}" alt="{{ $post->title }}" loading="lazy">
                            @else
                                <div class="pt-fallback" style="background: linear-gradient(135deg, {{ $post->category->color ?? '#a8071a' }}, #0d1929);">
                                    <i class="fa-solid fa-{{ $post->category->icon ?? 'newspaper' }}"></i>
                                </div>
                            @endif
                            <span class="pt-cat" style="background: rgba({{ $i === 0 ? '254,212,42' : '254,212,42' }}, .92); color: #4a060e;">{{ $post->category->name }}</span>
                        </div>
                        <div class="pt-body">
                            <h3 class="pt-title">{{ $post->title }}</h3>
                            @if($post->excerpt)
                            <p class="pt-excerpt">{{ Str::limit(strip_tags($post->excerpt), 110) }}</p>
                            @endif
                            <div class="pt-meta">
                                <span><i class="fa-regular fa-clock"></i> {{ $post->published_at?->diffForHumans() }}</span>
                                <span><i class="fa-regular fa-eye"></i> {{ number_format($post->views) }}</span>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
                @else
                <div class="dx-card dx-card--pad text-center" style="padding: 3rem;">
                    <i class="fa-solid fa-folder-open" style="font-size: 2.5rem; color: var(--d-gold); margin-bottom: 1rem;"></i>
                    <p style="color: var(--d-text-mute); margin: 0;">Chưa có bài viết nào.</p>
                </div>
                @endif

                <div class="mt-5 pagination-pro">
                    {{ $posts->onEachSide(1)->links('pagination::tailwind') }}
                </div>
            </div>

            {{-- Sidebar --}}
            <aside class="col-lg-4">
                <div class="dx-card dx-card--pad mb-4" data-aos="fade-up">
                    <h3 class="aside-h"><i class="fa-solid fa-layer-group"></i> Chuyên mục</h3>
                    <ul class="cat-list">
                        @foreach($categories as $c)
                        <li>
                            <a href="{{ route('categories.show', $c->slug) }}">
                                <span class="cat-dot" style="background: {{ $c->color }}"></span>
                                <span class="cat-name">{{ $c->name }}</span>
                                <span class="cat-count">{{ $c->posts_count }}</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <div class="dx-card dx-card--pad" data-aos="fade-up" data-aos-delay="100">
                    <h3 class="aside-h"><i class="fa-solid fa-magnifying-glass"></i> Tìm kiếm</h3>
                    <form action="{{ route('search') }}" method="GET">
                        <input name="q" placeholder="Nhập từ khoá..." class="dx-input">
                        <button type="submit" class="dx-btn dx-btn-primary mt-3 w-100" style="justify-content: center;">
                            <i class="fa-solid fa-magnifying-glass"></i> Tìm kiếm
                        </button>
                    </form>
                </div>
            </aside>
        </div>
    </div>
</section>

<style>
/* Featured bento for posts */
.bento-feat { display: grid; grid-template-columns: repeat(12, 1fr); grid-auto-rows: 200px; gap: 1.25rem; }
.bf-cell {
    position: relative; overflow: hidden; border-radius: 16px;
    grid-column: span 4; grid-row: span 1;
    background: var(--d-navy);
    border: 1px solid var(--d-line);
    text-decoration: none;
    transition: transform .5s cubic-bezier(.2,.8,.2,1), box-shadow .45s, border-color .35s;
    isolation: isolate;
}
.bf-cell.bf-hero { grid-column: span 6; grid-row: span 2; }
@media (max-width: 768px) { .bento-feat { grid-template-columns: 1fr; } .bf-cell { grid-column: span 1; grid-row: span 1; } .bf-cell.bf-hero { grid-row: span 2; } }
.bf-cell img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform 1.1s cubic-bezier(.2,.8,.2,1), filter .5s; z-index: 0; }
.bf-fallback { position: absolute; inset: 0; display: grid; place-items: center; color: rgba(255,255,255,.25); font-size: 4rem; z-index: 0; }
.bf-cell::after { content: ''; position: absolute; inset: 0; background: linear-gradient(180deg, transparent 30%, rgba(0,0,0,.88)); z-index: 1; }
.bf-cell:hover { transform: translateY(-6px); box-shadow: 0 28px 56px -18px rgba(0,0,0,.6); border-color: var(--d-line-hot); }
.bf-cell:hover img { transform: scale(1.08); filter: saturate(1.15); }
.bf-overlay { position: absolute; left: 1.4rem; right: 1.4rem; bottom: 1.4rem; z-index: 2; color: #fff; }
.bf-tag { display: inline-flex; align-items: center; gap: .4rem; padding: .3rem .8rem; background: var(--d-gold); color: #4a060e; font-size: 10px; font-weight: 800; letter-spacing: .15em; text-transform: uppercase; border-radius: 999px; margin-bottom: .7rem; }
.bf-title { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; letter-spacing: -0.018em; line-height: 1.18; margin: 0 0 .4rem; font-size: 1.1rem; color: #fff; }
.bf-cell.bf-hero .bf-title { font-size: 1.7rem; }
.bf-excerpt { font-size: 13px; color: rgba(255,255,255,.75); line-height: 1.55; margin: .5rem 0; }
.bf-meta { display: flex; gap: 1rem; font-size: 11.5px; color: rgba(255,255,255,.65); }

/* Post tile grid (sidebar layout) */
.post-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1.25rem; }
.post-tile { text-decoration: none; color: inherit; display: flex; flex-direction: column; }
.pt-thumb { position: relative; aspect-ratio: 16 / 10; overflow: hidden; background: var(--d-navy); }
.pt-thumb img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform 1s cubic-bezier(.2,.8,.2,1); }
.pt-fallback { position: absolute; inset: 0; display: grid; place-items: center; color: rgba(255,255,255,.25); font-size: 2.5rem; }
.post-tile:hover .pt-thumb img { transform: scale(1.08); }
.pt-cat { position: absolute; top: .7rem; left: .7rem; z-index: 2; padding: .25rem .6rem; font-size: 9.5px; font-weight: 800; letter-spacing: .15em; text-transform: uppercase; border-radius: 999px; backdrop-filter: blur(8px); }
.pt-body { padding: 1.1rem 1.2rem 1.3rem; flex: 1; display: flex; flex-direction: column; }
.pt-title { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 15px; letter-spacing: -0.01em; line-height: 1.35; color: #fff; margin: 0 0 .6rem; transition: color .25s; }
.post-tile:hover .pt-title { color: var(--d-gold); }
.pt-excerpt { font-size: 12.5px; color: var(--d-text-mute); line-height: 1.55; margin: 0 0 .8rem; flex: 1; }
.pt-meta { display: flex; gap: .9rem; font-size: 11px; color: var(--d-text-mute); padding-top: .75rem; border-top: 1px solid var(--d-line); }

/* Sidebar */
.aside-h { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 1rem; color: #fff; margin: 0 0 1rem; padding-bottom: .75rem; border-bottom: 1px solid var(--d-line); display: flex; align-items: center; gap: .6rem; }
.aside-h i { color: var(--d-gold); font-size: 13px; }
.cat-list { list-style: none; padding: 0; margin: 0; }
.cat-list li a { display: flex; align-items: center; gap: .65rem; padding: .65rem .5rem; text-decoration: none; transition: all .25s; border-radius: 8px; }
.cat-list li a:hover { background: rgba(254,212,42,.05); }
.cat-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
.cat-name { flex: 1; font-size: 13px; color: var(--d-text); transition: color .2s; }
.cat-list li a:hover .cat-name { color: var(--d-gold); }
.cat-count { font-size: 11px; color: var(--d-text-mute); font-family: 'JetBrains Mono', monospace; }
</style>
@endsection
