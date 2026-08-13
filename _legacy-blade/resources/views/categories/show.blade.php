@extends('layouts.app')

@section('title', $category->name)
@section('description', $category->description)

@section('content')

<section class="dx-section" style="padding-top: 5rem; padding-bottom: 3rem;">
    <div class="dx-container">
        <div class="dx-crumb">
            <a href="{{ route('home') }}"><i class="fa-solid fa-house me-1"></i>Trang chủ</a>
            <i class="fa-solid fa-chevron-right sep"></i>
            <a href="{{ route('posts.index') }}">Tin tức</a>
            <i class="fa-solid fa-chevron-right sep"></i>
            <span class="dx-grad" style="font-weight: 700;">{{ $category->name }}</span>
        </div>

        <div class="cat-head">
            <div>
                <span class="dx-kicker"><span class="dot"></span> Chuyên mục</span>
                <h1 class="dx-title">{{ $category->name }}</h1>
                @if($category->description)
                <p class="dx-lead" style="margin-left: 0;">{{ $category->description }}</p>
                @endif
            </div>
            <div class="cat-ico" style="background: linear-gradient(135deg, {{ $category->color }}, #0d1929);">
                <i class="fa-solid fa-{{ $category->icon ?? 'newspaper' }}"></i>
            </div>
        </div>
    </div>
</section>

<section class="dx-section" style="padding-top: 0;">
    <div class="dx-container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="d-flex align-items-end justify-content-between mb-4">
                    <h2 class="dx-title" style="font-size: 1.4rem; margin: 0; display: inline-flex; align-items: center; gap: .75rem;">
                        <span style="width: 4px; height: 22px; background: linear-gradient(180deg, var(--d-red), var(--d-gold)); display: inline-block;"></span>
                        Bài viết
                    </h2>
                    <span style="color: var(--d-text-mute); font-size: 13px;">{{ $posts->total() }} bài</span>
                </div>

                @if($posts->isNotEmpty())
                <div class="cat-posts">
                    @foreach($posts as $i => $post)
                    <a href="{{ route('posts.show', $post->slug) }}" class="cat-post" data-aos="fade-up" data-aos-delay="{{ ($i % 4) * 60 }}">
                        <div class="cp-thumb">
                            @if($post->thumbnail)<img src="{{ $post->thumbnail }}" alt="{{ $post->title }}" loading="lazy">
                            @else<div class="cp-fallback" style="background: linear-gradient(135deg, {{ $category->color }}, #0d1929);"><i class="fa-solid fa-{{ $category->icon ?? 'newspaper' }}"></i></div>@endif
                        </div>
                        <div class="cp-body">
                            <h3>{{ $post->title }}</h3>
                            @if($post->excerpt)<p>{{ Str::limit(strip_tags($post->excerpt), 100) }}</p>@endif
                            <div class="cp-meta">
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
                    <p style="color: var(--d-text-mute); margin: 0;">Chưa có bài viết nào trong chuyên mục này.</p>
                </div>
                @endif

                <div class="mt-5 pagination-pro">{{ $posts->onEachSide(1)->links('pagination::tailwind') }}</div>
            </div>

            <aside class="col-lg-4">
                <div class="dx-card dx-card--pad" data-aos="fade-up">
                    <h3 class="aside-h"><i class="fa-solid fa-layer-group"></i> Chuyên mục khác</h3>
                    <ul class="cat-list">
                        @foreach($otherCategories as $c)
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
            </aside>
        </div>
    </div>
</section>

<style>
.cat-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 2rem; flex-wrap: wrap; margin-top: 1.5rem; }
.cat-ico { width: 96px; height: 96px; display: grid; place-items: center; color: var(--d-gold); border-radius: 20px; font-size: 2.2rem; border: 2px solid var(--d-line-hot); box-shadow: 0 16px 40px -12px rgba(0,0,0,.5); }

.cat-posts { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1.25rem; }
.cat-post { background: var(--d-glass); border: 1px solid var(--d-line); border-radius: 14px; overflow: hidden; backdrop-filter: blur(20px); text-decoration: none; color: inherit; transition: transform .45s cubic-bezier(.2,.8,.2,1), border-color .3s, box-shadow .4s; display: flex; flex-direction: column; }
.cat-post:hover { transform: translateY(-5px); border-color: var(--d-line-hot); box-shadow: 0 22px 44px -16px rgba(0,0,0,.5); }
.cp-thumb { position: relative; aspect-ratio: 16 / 10; overflow: hidden; background: var(--d-navy); }
.cp-thumb img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform 1s; }
.cat-post:hover .cp-thumb img { transform: scale(1.06); }
.cp-fallback { position: absolute; inset: 0; display: grid; place-items: center; color: rgba(255,255,255,.25); font-size: 2.5rem; }
.cp-body { padding: 1.1rem 1.2rem 1.3rem; flex: 1; display: flex; flex-direction: column; }
.cp-body h3 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 14.5px; color: #fff; line-height: 1.35; margin: 0 0 .55rem; transition: color .2s; }
.cat-post:hover h3 { color: var(--d-gold); }
.cp-body p { font-size: 12.5px; color: var(--d-text-mute); line-height: 1.55; margin: 0 0 .8rem; flex: 1; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.cp-meta { display: flex; gap: .9rem; font-size: 11px; color: var(--d-text-mute); padding-top: .75rem; border-top: 1px solid var(--d-line); }
.cp-meta i { color: var(--d-gold); margin-right: .25rem; }

.aside-h { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 1rem; color: #fff; margin: 0 0 1rem; padding-bottom: .75rem; border-bottom: 1px solid var(--d-line); display: flex; align-items: center; gap: .55rem; }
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
