/*
 * Service worker cho Cổng thông tin điện tử Bộ Công an.
 *
 * Nguyên tắc:
 *  - Tài nguyên tĩnh của Next (đã gắn mã băm vào tên) → cache-first, rất nhanh.
 *  - Trang HTML → network-first, hỏng mạng mới rơi về trang offline.
 *    Không dùng cache-first cho HTML để nội dung không bị cũ sau khi deploy.
 *  - Không đụng tới /admin, /api, và request không phải GET.
 */

const VERSION = 'v1';
const STATIC_CACHE = `bca-static-${VERSION}`;
const PAGE_CACHE = `bca-pages-${VERSION}`;
const OFFLINE_URL = '/offline.html';

const PRECACHE = [OFFLINE_URL, '/images/emblem/cand-emblem.svg', '/manifest.webmanifest'];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches
      .open(STATIC_CACHE)
      .then((cache) => cache.addAll(PRECACHE))
      .then(() => self.skipWaiting())
  );
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches
      .keys()
      .then((keys) =>
        Promise.all(
          keys
            .filter((k) => k.startsWith('bca-') && k !== STATIC_CACHE && k !== PAGE_CACHE)
            .map((k) => caches.delete(k))
        )
      )
      .then(() => self.clients.claim())
  );
});

/** Những đường dẫn service worker phải tránh hoàn toàn. */
function isExcluded(url) {
  return (
    url.pathname.startsWith('/admin') ||
    url.pathname.startsWith('/api') ||
    url.pathname === '/feed' ||
    url.pathname === '/sitemap.xml' ||
    url.pathname === '/robots.txt'
  );
}

function isStaticAsset(url) {
  return (
    url.pathname.startsWith('/_next/static/') ||
    url.pathname.startsWith('/images/') ||
    /\.(?:css|js|woff2?|ttf|otf|svg|png|jpe?g|webp|gif|ico)$/i.test(url.pathname)
  );
}

self.addEventListener('fetch', (event) => {
  const { request } = event;

  if (request.method !== 'GET') return;

  const url = new URL(request.url);

  // Bỏ qua request tới máy chủ khác (API, ảnh do Laravel phục vụ).
  if (url.origin !== self.location.origin) return;
  if (isExcluded(url)) return;

  // Điều hướng trang: ưu tiên mạng, hỏng mạng thì lấy bản đã lưu, cuối cùng là trang offline.
  if (request.mode === 'navigate') {
    event.respondWith(
      fetch(request)
        .then((response) => {
          const copy = response.clone();
          caches.open(PAGE_CACHE).then((cache) => cache.put(request, copy));
          return response;
        })
        .catch(async () => {
          const cached = await caches.match(request);
          return cached || caches.match(OFFLINE_URL);
        })
    );
    return;
  }

  // Tài nguyên tĩnh: lấy từ cache trước cho nhanh, nền tải bản mới về.
  if (isStaticAsset(url)) {
    event.respondWith(
      caches.match(request).then((cached) => {
        const network = fetch(request)
          .then((response) => {
            if (response.ok) {
              const copy = response.clone();
              caches.open(STATIC_CACHE).then((cache) => cache.put(request, copy));
            }
            return response;
          })
          .catch(() => cached);

        return cached || network;
      })
    );
  }
});
