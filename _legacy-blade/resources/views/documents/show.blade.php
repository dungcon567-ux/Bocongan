@extends('layouts.app')

@section('title', $document->number . ' — ' . $document->title)
@section('description', $document->summary)

@section('content')

<section class="dx-section" style="padding-top: 5rem; padding-bottom: 1.5rem;">
    <div class="dx-container">
        <div class="dx-crumb">
            <a href="{{ route('home') }}"><i class="fa-solid fa-house me-1"></i>Trang chủ</a>
            <i class="fa-solid fa-chevron-right sep"></i>
            <a href="{{ route('documents.index') }}">Văn bản</a>
            <i class="fa-solid fa-chevron-right sep"></i>
            <span class="dx-grad" style="font-weight: 700; font-family: 'JetBrains Mono', monospace; font-size: 12px;">{{ $document->number }}</span>
        </div>
    </div>
</section>

<section class="dx-section" style="padding-top: 1rem;">
    <div class="dx-container">
        <div class="row g-4">
            <article class="col-lg-8">
                <div class="dx-card dx-card--pad" style="padding: 2.5rem;" data-aos="fade-up">
                    <div class="doc-badges">
                        <span class="badge-type">{{ $document->type_label }}</span>
                        @php($s = \App\Models\Document::STATUSES[$document->status] ?? null)
                        <span class="badge-st badge-st-{{ $s['badge'] ?? 'gray' }}">{{ $s['label'] ?? '—' }}</span>
                        @if($document->is_featured)<span class="badge-feat"><i class="fa-solid fa-star"></i> Nổi bật</span>@endif
                    </div>

                    <div class="doc-number">{{ $document->number }}</div>
                    <h1 class="doc-h1">{{ $document->title }}</h1>

                    <dl class="doc-meta-grid">
                        <div><dt>Loại văn bản</dt><dd>{{ $document->type_label }}</dd></div>
                        <div><dt>Cơ quan BH</dt><dd>{{ $document->issuer ?? '—' }}</dd></div>
                        <div><dt>Ngày ban hành</dt><dd>{{ $document->issued_date?->format('d/m/Y') ?? '—' }}</dd></div>
                        <div><dt>Ngày hiệu lực</dt><dd>{{ $document->effective_date?->format('d/m/Y') ?? '—' }}</dd></div>
                        @if($document->field)
                        <div style="grid-column: span 2;"><dt>Lĩnh vực</dt><dd>{{ $document->field }}</dd></div>
                        @endif
                    </dl>

                    @if($document->summary)
                    <div class="doc-summary">
                        <h3>Trích yếu</h3>
                        <p>{{ $document->summary }}</p>
                    </div>
                    @endif

                    @if($document->file_url)
                    <div class="doc-download">
                        <a href="{{ $document->file_url }}" target="_blank" class="dx-btn dx-btn-primary">
                            <i class="fa-solid fa-file-pdf"></i> Tải xuống văn bản (PDF)
                        </a>
                    </div>
                    @endif
                </div>
            </article>

            <aside class="col-lg-4">
                <div class="dx-card dx-card--pad" style="position: sticky; top: 7rem;" data-aos="fade-up" data-aos-delay="100">
                    <h3 class="aside-h"><i class="fa-solid fa-list"></i> Văn bản liên quan</h3>
                    <ul class="rel-doc-list">
                        @forelse($related as $r)
                        <li>
                            <a href="{{ route('documents.show', $r) }}">
                                <div class="rdl-num">{{ $r->number }}</div>
                                <div class="rdl-title">{{ $r->title }}</div>
                                <div class="rdl-date">{{ $r->issued_date?->format('d/m/Y') }}</div>
                            </a>
                        </li>
                        @empty
                        <li class="rdl-empty">Không có văn bản liên quan.</li>
                        @endforelse
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</section>

<style>
.doc-badges { display: flex; flex-wrap: wrap; gap: .5rem; margin-bottom: 1.5rem; }
.badge-feat { display: inline-flex; align-items: center; gap: .3rem; padding: .3rem .65rem; font-size: 10px; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; background: rgba(254,212,42,.15); color: var(--d-gold); border: 1px solid var(--d-line-hot); border-radius: 999px; }
.doc-number { font-family: 'JetBrains Mono', monospace; color: var(--d-gold); font-weight: 700; font-size: 14px; letter-spacing: .04em; margin-bottom: .8rem; }
.doc-h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: clamp(1.5rem, 3.5vw, 2.4rem); line-height: 1.2; letter-spacing: -0.025em; color: #fff; margin: 0 0 2rem; }
.doc-meta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin: 2rem 0; }
@media (max-width: 640px) { .doc-meta-grid { grid-template-columns: 1fr; } }
.doc-meta-grid > div { background: rgba(255,255,255,.03); border: 1px solid var(--d-line); border-radius: 12px; padding: 1rem 1.2rem; backdrop-filter: blur(10px); }
.doc-meta-grid dt { font-size: 10px; color: var(--d-gold); text-transform: uppercase; letter-spacing: .2em; margin-bottom: .3rem; font-weight: 700; }
.doc-meta-grid dd { color: #fff; font-weight: 600; font-size: 14px; margin: 0; line-height: 1.4; }
.doc-summary { margin: 2rem 0; padding-top: 2rem; border-top: 1px solid var(--d-line); }
.doc-summary h3 { font-size: 11px; font-weight: 800; letter-spacing: .2em; text-transform: uppercase; color: var(--d-gold); margin: 0 0 1rem; }
.doc-summary p { color: var(--d-text); line-height: 1.75; font-size: 15px; margin: 0; }
.doc-download { margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--d-line); }

.aside-h { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 1rem; color: #fff; margin: 0 0 1.2rem; padding-bottom: .8rem; border-bottom: 1px solid var(--d-line); display: flex; align-items: center; gap: .55rem; }
.aside-h i { color: var(--d-gold); font-size: 13px; }
.rel-doc-list { list-style: none; padding: 0; margin: 0; }
.rel-doc-list li { padding: 1rem 0; border-bottom: 1px solid var(--d-line); }
.rel-doc-list li:last-child { border-bottom: 0; padding-bottom: 0; }
.rel-doc-list a { display: block; text-decoration: none; }
.rdl-num { font-family: 'JetBrains Mono', monospace; font-size: 11px; color: var(--d-gold); font-weight: 700; letter-spacing: .03em; margin-bottom: .3rem; }
.rdl-title { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 600; font-size: 13px; color: var(--d-text); line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; transition: color .2s; }
.rel-doc-list a:hover .rdl-title { color: var(--d-gold); }
.rdl-date { font-size: 11px; color: var(--d-text-mute); margin-top: .35rem; }
.rdl-empty { color: var(--d-text-mute); font-size: 13px; padding: 1rem 0; }
</style>
@endsection
