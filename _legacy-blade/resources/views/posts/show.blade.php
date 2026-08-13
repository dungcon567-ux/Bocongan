@extends('layouts.app')

@section('title', $post->title)
@section('description', $post->excerpt)

@section('content')

<section class="dx-section" style="padding-top: 5rem; padding-bottom: 0;">
    <div class="dx-container">
        <div class="dx-crumb">
            <a href="{{ route('home') }}"><i class="fa-solid fa-house me-1"></i>Trang chủ</a>
            <i class="fa-solid fa-chevron-right sep"></i>
            <a href="{{ route('posts.index') }}">Tin tức</a>
            <i class="fa-solid fa-chevron-right sep"></i>
            <a href="{{ route('categories.show', $post->category->slug) }}">{{ $post->category->name }}</a>
        </div>
    </div>
</section>

<section class="dx-section" style="padding-top: 1.5rem;">
    <div class="dx-container">
        <div class="row g-5">
            <article class="col-lg-8">
                <div class="article-head" data-aos="fade-up">
                    <span class="dx-kicker"><span class="dot"></span> {{ $post->category->name }}</span>
                    <h1 class="dx-title" style="font-size: clamp(1.9rem, 4vw, 3rem);">{{ $post->title }}</h1>
                    <div class="article-meta">
                        <span><i class="fa-regular fa-user"></i> {{ $post->author }}</span>
                        <span><i class="fa-regular fa-clock"></i> {{ $post->published_at?->translatedFormat('l, d/m/Y · H:i') }}</span>
                        <span><i class="fa-regular fa-eye"></i> {{ number_format($post->views) }} lượt</span>
                    </div>
                </div>

                <div class="article-hero" data-aos="fade-up">
                    @if($post->thumbnail)
                        <img src="{{ $post->thumbnail }}" alt="{{ $post->title }}">
                        <div class="ah-glow"></div>
                    @else
                        <div class="ah-fallback" style="background: linear-gradient(135deg, {{ $post->category->color ?? '#a8071a' }}, #0d1929);">
                            <i class="fa-solid fa-{{ $post->category->icon ?? 'newspaper' }}"></i>
                        </div>
                    @endif
                </div>

                @if($post->excerpt)
                <div class="article-excerpt" data-aos="fade-up">
                    <i class="fa-solid fa-quote-left"></i>
                    <p>{{ $post->excerpt }}</p>
                </div>
                @endif

                <div class="prose-vn article-body" data-aos="fade-up">
                    {!! $post->content !!}
                </div>

                <div class="article-share" data-aos="fade-up">
                    <span><i class="fa-solid fa-share-nodes"></i> Chia sẻ bài viết</span>
                    @php
                        $url = urlencode(request()->fullUrl());
                        $title = urlencode($post->title);
                    @endphp
                    <div class="share-btns">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $url }}" target="_blank" rel="noopener" class="share-btn" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="https://twitter.com/intent/tweet?url={{ $url }}&text={{ $title }}" target="_blank" rel="noopener" class="share-btn" title="X"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="https://t.me/share/url?url={{ $url }}&text={{ $title }}" target="_blank" rel="noopener" class="share-btn" title="Telegram"><i class="fa-brands fa-telegram"></i></a>
                        <button type="button" class="share-btn" onclick="navigator.clipboard.writeText(window.location.href).then(()=>{ this.innerHTML='<i class=\'fa-solid fa-check\'></i>'; setTimeout(()=>this.innerHTML='<i class=\'fa-solid fa-link\'></i>',1500); })" title="Sao chép"><i class="fa-solid fa-link"></i></button>
                    </div>
                </div>

                @if($related->isNotEmpty())
                <div class="article-related" data-aos="fade-up">
                    <h3 class="section-h"><span class="bar"></span> Bài viết liên quan</h3>
                    <div class="related-grid">
                        @foreach($related as $r)
                        <a href="{{ route('posts.show', $r->slug) }}" class="related-card">
                            <div class="rc-thumb">
                                @if($r->thumbnail)
                                    <img src="{{ $r->thumbnail }}" alt="{{ $r->title }}" loading="lazy">
                                @else
                                    <div class="rc-fallback" style="background: linear-gradient(135deg, {{ $r->category->color ?? '#a8071a' }}, #0d1929);"><i class="fa-solid fa-{{ $r->category->icon ?? 'newspaper' }}"></i></div>
                                @endif
                            </div>
                            <div class="rc-body">
                                <span class="rc-cat">{{ $r->category->name }}</span>
                                <h4>{{ $r->title }}</h4>
                                <div class="rc-meta"><i class="fa-regular fa-clock"></i> {{ $r->published_at?->diffForHumans() }}</div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </article>

            <aside class="col-lg-4">
                <div class="dx-card dx-card--pad article-aside" data-aos="fade-up">
                    <h3 class="aside-h"><i class="fa-solid fa-fire"></i> Tin mới nhất</h3>
                    <ol class="latest-list">
                        @foreach($latest as $i => $p)
                        <li>
                            <a href="{{ route('posts.show', $p->slug) }}">
                                <span class="latest-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <div class="min-w-0">
                                    <h4>{{ $p->title }}</h4>
                                    <div class="latest-meta"><i class="fa-regular fa-clock"></i> {{ $p->published_at?->diffForHumans() }}</div>
                                </div>
                            </a>
                        </li>
                        @endforeach
                    </ol>
                </div>
            </aside>
        </div>
    </div>
</section>

<style>
.article-head { margin-bottom: 2.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--d-line); }
.article-head .dx-title { font-family: 'Plus Jakarta Sans', sans-serif; }
.article-meta { display: flex; flex-wrap: wrap; gap: 1.5rem; font-size: 13px; color: var(--d-text-mute); margin-top: 1.2rem; }
.article-meta i { color: var(--d-gold); margin-right: .35rem; }

.article-hero { position: relative; aspect-ratio: 16 / 9; overflow: hidden; border-radius: 16px; border: 1px solid var(--d-line); background: var(--d-navy); margin-bottom: 2rem; box-shadow: 0 24px 50px -18px rgba(0,0,0,.5); }
.article-hero img { width: 100%; height: 100%; object-fit: cover; }
.article-hero .ah-glow { position: absolute; inset: 0; background: radial-gradient(ellipse 60% 50% at 50% 100%, rgba(254,212,42,.15), transparent 70%); pointer-events: none; }
.article-hero .ah-fallback { position: absolute; inset: 0; display: grid; place-items: center; color: rgba(255,255,255,.25); font-size: 6rem; }

.article-excerpt {
    position: relative;
    background: rgba(254,212,42,.05);
    border: 1px solid var(--d-line-hot);
    border-radius: 14px;
    padding: 1.8rem 1.8rem 1.8rem 4.5rem;
    margin: 2rem 0;
    backdrop-filter: blur(10px);
}
.article-excerpt i.fa-quote-left { position: absolute; left: 1.5rem; top: 1.5rem; color: var(--d-gold); font-size: 1.8rem; opacity: .6; }
.article-excerpt p { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 600; font-size: 1.1rem; line-height: 1.7; color: #fff; margin: 0; letter-spacing: -0.005em; }

.article-body { margin: 2.5rem 0; }

.article-share {
    margin: 3rem 0;
    padding: 1.5rem 1.8rem;
    background: var(--d-glass);
    border: 1px solid var(--d-line);
    border-radius: 14px;
    backdrop-filter: blur(10px);
    display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;
}
.article-share > span { color: var(--d-gold); font-size: 12px; font-weight: 700; letter-spacing: .15em; text-transform: uppercase; }
.article-share i { margin-right: .5rem; }
.share-btns { display: flex; gap: .5rem; }
.share-btn { width: 40px; height: 40px; display: grid; place-items: center; background: rgba(255,255,255,.05); border: 1px solid var(--d-line); color: #fff; border-radius: 10px; cursor: pointer; transition: all .25s; text-decoration: none; }
.share-btn:hover { background: var(--d-red); border-color: var(--d-red); color: var(--d-gold); transform: translateY(-2px); }

.section-h { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 1.4rem; color: #fff; margin: 0 0 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid var(--d-line); display: flex; align-items: center; gap: .8rem; }
.section-h .bar { width: 4px; height: 22px; background: linear-gradient(180deg, var(--d-red), var(--d-gold)); display: inline-block; }

.related-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1.25rem; }
.related-card { text-decoration: none; color: inherit; background: var(--d-glass); border: 1px solid var(--d-line); border-radius: 14px; overflow: hidden; backdrop-filter: blur(20px); transition: transform .45s cubic-bezier(.2,.8,.2,1), box-shadow .35s, border-color .3s; display: flex; flex-direction: column; }
.related-card:hover { transform: translateY(-5px); border-color: var(--d-line-hot); box-shadow: 0 20px 40px -16px rgba(0,0,0,.5); }
.rc-thumb { position: relative; aspect-ratio: 16 / 10; overflow: hidden; background: var(--d-navy); }
.rc-thumb img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform 1s; }
.related-card:hover .rc-thumb img { transform: scale(1.08); }
.rc-fallback { position: absolute; inset: 0; display: grid; place-items: center; font-size: 2rem; color: rgba(255,255,255,.25); }
.rc-body { padding: 1rem 1.1rem 1.2rem; }
.rc-cat { font-size: 10px; font-weight: 800; letter-spacing: .15em; text-transform: uppercase; color: var(--d-gold); }
.rc-body h4 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 14px; color: #fff; line-height: 1.35; margin: .4rem 0 .7rem; letter-spacing: -0.005em; }
.related-card:hover .rc-body h4 { color: var(--d-gold); }
.rc-meta { font-size: 11px; color: var(--d-text-mute); }

.article-aside { position: sticky; top: 7rem; }
.aside-h { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 1rem; color: #fff; margin: 0 0 1.2rem; padding-bottom: .8rem; border-bottom: 1px solid var(--d-line); display: flex; align-items: center; gap: .6rem; }
.aside-h i { color: var(--d-gold); font-size: 13px; }
.latest-list { list-style: none; padding: 0; margin: 0; }
.latest-list li { padding: .9rem 0; border-bottom: 1px solid var(--d-line); }
.latest-list li:last-child { border-bottom: 0; padding-bottom: 0; }
.latest-list li a { display: flex; gap: .9rem; text-decoration: none; align-items: flex-start; }
.latest-num { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 1.4rem; line-height: 1; color: var(--d-gold); width: 28px; flex-shrink: 0; letter-spacing: -0.03em; }
.latest-list h4 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 600; font-size: 13px; line-height: 1.4; color: var(--d-text); margin: 0 0 .4rem; transition: color .25s; }
.latest-list li a:hover h4 { color: var(--d-gold); }
.latest-meta { font-size: 11px; color: var(--d-text-mute); }
.latest-meta i { color: var(--d-gold); margin-right: .25rem; }
</style>
@endsection
