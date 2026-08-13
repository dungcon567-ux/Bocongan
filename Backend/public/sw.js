/**
 * Service Worker — Bộ Công an Việt Nam
 * Strategy:
 *  - Static assets (CSS/JS/fonts/images) → cache-first
 *  - HTML pages → network-first, cache fallback
 *  - API + admin → network-only (always fresh)
 */
const CACHE_VERSION = 'cand-v1';
const STATIC_CACHE  = `${CACHE_VERSION}-static`;
const PAGE_CACHE    = `${CACHE_VERSION}-pages`;

// Precache critical assets on install
const PRECACHE_URLS = [
    '/',
    '/images/emblem/cand-emblem.svg',
    '/manifest.webmanifest',
];

// ============== INSTALL ==============
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(STATIC_CACHE).then((cache) => cache.addAll(PRECACHE_URLS))
            .catch(() => {}) // ignore if some assets unavailable
    );
    self.skipWaiting();
});

// ============== ACTIVATE — clean old caches ==============
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(
                keys.filter(k => !k.startsWith(CACHE_VERSION)).map(k => caches.delete(k))
            )
        )
    );
    self.clients.claim();
});

// ============== FETCH ==============
self.addEventListener('fetch', (event) => {
    const req = event.request;
    if (req.method !== 'GET') return;

    const url = new URL(req.url);

    // Skip cross-origin (except CDN we trust)
    if (url.origin !== location.origin && !isTrustedCDN(url.origin)) return;

    // Skip admin, login, API — always fresh
    if (url.pathname.startsWith('/admin') ||
        url.pathname.startsWith('/login') ||
        url.pathname.startsWith('/logout') ||
        url.pathname.startsWith('/api') ||
        url.pathname.startsWith('/livewire')) {
        return;
    }

    // HTML pages — network-first
    if (req.mode === 'navigate' || req.headers.get('Accept')?.includes('text/html')) {
        event.respondWith(networkFirst(req, PAGE_CACHE));
        return;
    }

    // Static assets — cache-first
    if (isStaticAsset(url.pathname) || isTrustedCDN(url.origin)) {
        event.respondWith(cacheFirst(req, STATIC_CACHE));
        return;
    }
});

function isStaticAsset(pathname) {
    return /\.(css|js|svg|png|jpe?g|gif|webp|avif|ico|woff2?|ttf|otf|eot)$/i.test(pathname);
}

function isTrustedCDN(origin) {
    return [
        'https://fonts.googleapis.com',
        'https://fonts.gstatic.com',
        'https://cdn.jsdelivr.net',
        'https://cdnjs.cloudflare.com',
    ].includes(origin);
}

async function cacheFirst(req, cacheName) {
    const cache = await caches.open(cacheName);
    const cached = await cache.match(req);
    if (cached) return cached;
    try {
        const res = await fetch(req);
        if (res && res.status === 200) cache.put(req, res.clone()).catch(() => {});
        return res;
    } catch {
        return cached || new Response('Offline', { status: 503, statusText: 'Service Unavailable' });
    }
}

async function networkFirst(req, cacheName) {
    const cache = await caches.open(cacheName);
    try {
        const res = await fetch(req);
        if (res && res.status === 200) cache.put(req, res.clone()).catch(() => {});
        return res;
    } catch {
        const cached = await cache.match(req);
        if (cached) return cached;
        // Offline fallback page
        return new Response(
            '<!DOCTYPE html><html lang="vi"><head><meta charset="utf-8"><title>Mất kết nối</title>' +
            '<style>body{font-family:system-ui,sans-serif;background:#06080f;color:#fff;display:grid;place-items:center;min-height:100vh;margin:0;text-align:center;padding:2rem;}' +
            'h1{color:#fde047;font-size:2rem;}p{color:#94a3b8;}button{margin-top:1rem;padding:.8rem 1.5rem;background:#a8071a;color:#fff;border:0;border-radius:8px;cursor:pointer;font-size:14px;}</style>' +
            '</head><body><div><h1>Mất kết nối Internet</h1><p>Vui lòng kiểm tra kết nối và thử lại.</p><button onclick="location.reload()">Tải lại</button></div></body></html>',
            { headers: { 'Content-Type': 'text/html; charset=utf-8' }, status: 200 }
        );
    }
}
