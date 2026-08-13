'use client';

import { useEffect } from 'react';
import { usePathname } from 'next/navigation';

const prefersReducedMotion = () =>
  typeof window !== 'undefined' &&
  window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ------------------------------------------------------------------ *
 * Hiệu ứng chạy MỘT LẦN cho cả phiên: loader, cuộn mượt, con trỏ,
 * thanh trợ năng, hạt vàng nền, đổ bóng header.
 * ------------------------------------------------------------------ */
function useGlobalEffects() {
  useEffect(() => {
    const reduceMotion = prefersReducedMotion();
    const cleanups = [];

    /* ---------- Màn hình chờ lúc tải trang đầu tiên ---------- */
    (() => {
      const loader = document.getElementById('siteLoader');
      if (!loader) return;

      const minDuration = reduceMotion ? 0 : 1400;
      const startTime = performance.now();

      const hideLoader = () => {
        const wait = Math.max(0, minDuration - (performance.now() - startTime));
        setTimeout(() => {
          loader.classList.add('hidden');
          setTimeout(() => loader.remove(), 800);
        }, wait);
      };

      if (document.readyState === 'complete') hideLoader();
      else window.addEventListener('load', hideLoader, { once: true });

      setTimeout(() => loader.classList.add('hidden'), 5000);
    })();

    /* ---------- Đổ bóng header khi cuộn ---------- */
    const header = document.getElementById('site-header');
    const onHeaderScroll = () => header?.classList.toggle('scrolled', window.scrollY > 20);
    if (header) {
      window.addEventListener('scroll', onHeaderScroll, { passive: true });
      cleanups.push(() => window.removeEventListener('scroll', onHeaderScroll));
    }

    /* ---------- Thanh tiến trình cuộn + nút lên đầu trang + parallax ---------- */
    const progressEl = document.getElementById('scrollProgress');
    const backTopEl = document.getElementById('backToTop');
    let ticking = false;

    const onScroll = () => {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(() => {
        const y = window.scrollY;
        const max = document.documentElement.scrollHeight - window.innerHeight || 1;

        if (progressEl) progressEl.style.width = `${((y / max) * 100).toFixed(1)}%`;
        if (backTopEl) backTopEl.classList.toggle('show', y > 480);

        if (!reduceMotion) {
          document.querySelectorAll('.bg-orb').forEach((o, i) => {
            o.style.transform = `translateY(${y * (0.05 + i * 0.03)}px)`;
          });
          document.querySelectorAll('[data-parallax]').forEach((el) => {
            const speed = parseFloat(el.dataset.parallax || '0.15');
            const rect = el.getBoundingClientRect();
            const offset = (rect.top + rect.height / 2 - window.innerHeight / 2) * -speed;
            el.style.setProperty('--parallax-y', `${offset.toFixed(1)}px`);
            el.style.transform = `translate3d(0, ${offset.toFixed(1)}px, 0)`;
          });
        }

        ticking = false;
      });
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    cleanups.push(() => window.removeEventListener('scroll', onScroll));
    onScroll();

    /* ---------- Thanh công cụ trợ năng ---------- */
    (() => {
      const toolbar = document.getElementById('a11yToolbar');
      const toggle = document.getElementById('a11yToggle');
      const html = document.documentElement;
      const body = document.body;
      if (!toolbar) return;

      const savedFont = parseFloat(localStorage.getItem('a11y-font') || '1');
      html.style.fontSize = `${16 * savedFont}px`;
      if (localStorage.getItem('a11y-contrast') === '1') body.classList.add('a11y-contrast');

      const onToggle = () => {
        toolbar.classList.toggle('open');
        toggle.setAttribute('aria-expanded', String(toolbar.classList.contains('open')));
      };
      toggle?.addEventListener('click', onToggle);
      cleanups.push(() => toggle?.removeEventListener('click', onToggle));

      const setFont = (mult) => {
        const cur = parseFloat(localStorage.getItem('a11y-font') || '1');
        const next = Math.max(0.85, Math.min(1.5, mult === 'reset' ? 1 : cur + mult));
        localStorage.setItem('a11y-font', String(next));
        html.style.fontSize = `${16 * next}px`;
      };

      const bind = (id, handler) => {
        const el = document.getElementById(id);
        el?.addEventListener('click', handler);
        cleanups.push(() => el?.removeEventListener('click', handler));
      };

      bind('a11yIncrease', () => setFont(0.1));
      bind('a11yDecrease', () => setFont(-0.1));
      bind('a11yReset', () => setFont('reset'));
      bind('a11yContrast', (e) => {
        body.classList.toggle('a11y-contrast');
        e.currentTarget.classList.toggle('active');
        localStorage.setItem('a11y-contrast', body.classList.contains('a11y-contrast') ? '1' : '0');
      });
      bind('a11yPrint', () => window.print());

      const readBtn = document.getElementById('a11yRead');
      const onRead = () => {
        if (!('speechSynthesis' in window)) {
          alert('Trình duyệt của bạn không hỗ trợ chức năng đọc văn bản.');
          return;
        }
        if (speechSynthesis.speaking) {
          speechSynthesis.cancel();
          readBtn.classList.remove('active');
          return;
        }
        const main = document.querySelector('main, article, .prose-vn, [role="main"]') || document.body;
        const text = (main.innerText || '').trim().substring(0, 4000);
        if (!text) return;

        const speech = new SpeechSynthesisUtterance(text);
        speech.lang = 'vi-VN';
        speech.rate = 0.95;
        speech.onend = () => readBtn.classList.remove('active');
        speech.onerror = () => readBtn.classList.remove('active');
        readBtn.classList.add('active');
        speechSynthesis.speak(speech);
      };
      readBtn?.addEventListener('click', onRead);
      cleanups.push(() => readBtn?.removeEventListener('click', onRead));
    })();

    /* ---------- Vệt con trỏ vàng (chỉ máy có chuột) ---------- */
    let trailFrame = null;
    (() => {
      if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

      const dots = document.querySelectorAll('.trail-dot');
      if (!dots.length) return;

      document.documentElement.classList.add('has-trail-cursor');

      let mx = -200;
      let my = -200;
      let hasMoved = false;
      const positions = Array.from(dots, () => ({ x: -200, y: -200 }));

      const onMove = (e) => {
        mx = e.clientX;
        my = e.clientY;
        if (!hasMoved) {
          hasMoved = true;
          positions.forEach((p) => {
            p.x = mx;
            p.y = my;
          });
        }
      };
      const onDown = () => {
        dots.forEach((d, i) => {
          d.style.transition = 'transform .25s cubic-bezier(.2,.8,.2,1)';
          d.style.transform = `translate(${positions[i].x}px, ${positions[i].y}px) translate(-50%, -50%) scale(2)`;
        });
      };
      const onUp = () => dots.forEach((d) => { d.style.transition = ''; });
      const onLeave = () => dots.forEach((d) => { d.style.opacity = '0'; });
      const onEnter = () => dots.forEach((d) => d.style.removeProperty('opacity'));

      window.addEventListener('mousemove', onMove, { passive: true });
      window.addEventListener('mousedown', onDown);
      window.addEventListener('mouseup', onUp);
      document.addEventListener('mouseleave', onLeave);
      document.addEventListener('mouseenter', onEnter);

      const loop = () => {
        if (hasMoved) {
          let prevX = mx;
          let prevY = my;
          for (let i = 0; i < dots.length; i++) {
            const speed = 0.48 - i * 0.04;
            positions[i].x += (prevX - positions[i].x) * speed;
            positions[i].y += (prevY - positions[i].y) * speed;
            dots[i].style.transform =
              `translate(${positions[i].x.toFixed(1)}px, ${positions[i].y.toFixed(1)}px) translate(-50%, -50%)`;
            prevX = positions[i].x;
            prevY = positions[i].y;
          }
        }
        trailFrame = requestAnimationFrame(loop);
      };
      trailFrame = requestAnimationFrame(loop);

      cleanups.push(() => {
        window.removeEventListener('mousemove', onMove);
        window.removeEventListener('mousedown', onDown);
        window.removeEventListener('mouseup', onUp);
        document.removeEventListener('mouseleave', onLeave);
        document.removeEventListener('mouseenter', onEnter);
        if (trailFrame) cancelAnimationFrame(trailFrame);
      });
    })();

    /* ---------- Hạt bụi vàng nền ---------- */
    (() => {
      if (reduceMotion) return;
      const wrap = document.getElementById('bgParticles');
      if (!wrap || wrap.childElementCount) return;

      const count = window.innerWidth < 768 ? 14 : 28;
      for (let i = 0; i < count; i++) {
        const p = document.createElement('span');
        p.className = 'bg-particle';
        const size = (Math.random() * 2 + 1).toFixed(1);
        p.style.width = `${size}px`;
        p.style.height = `${size}px`;
        p.style.left = `${Math.random() * 100}%`;
        p.style.animationDuration = `${Math.random() * 20 + 18}s`;
        p.style.animationDelay = `${-Math.random() * 30}s`;
        p.style.opacity = (Math.random() * 0.6 + 0.3).toFixed(2);
        wrap.appendChild(p);
      }
    })();

    /* ---------- Cuộn mượt Lenis + nút lên đầu trang ---------- */
    let lenis = null;
    let lenisFrame = null;

    const onBackTop = () => {
      if (lenis) lenis.scrollTo(0, { duration: 1.5 });
      else window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
    };
    backTopEl?.addEventListener('click', onBackTop);
    cleanups.push(() => backTopEl?.removeEventListener('click', onBackTop));

    if (!reduceMotion) {
      import('lenis').then(({ default: Lenis }) => {
        lenis = new Lenis({
          duration: 1.2,
          easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
          smoothWheel: true,
          wheelMultiplier: 1,
          touchMultiplier: 1.5,
        });
        const raf = (time) => {
          lenis.raf(time);
          lenisFrame = requestAnimationFrame(raf);
        };
        lenisFrame = requestAnimationFrame(raf);
        window.__lenis = lenis;
      });
    }

    cleanups.push(() => {
      if (lenisFrame) cancelAnimationFrame(lenisFrame);
      lenis?.destroy();
      delete window.__lenis;
    });

    /* ---------- Bootstrap JS (offcanvas, tooltip, popover) ---------- */
    import('bootstrap/dist/js/bootstrap.bundle.min.js').then((mod) => {
      window.bootstrap = mod.default || mod;
    });

    return () => cleanups.forEach((fn) => fn());
  }, []);
}

/* ------------------------------------------------------------------ *
 * Hiệu ứng chạy LẠI mỗi khi đổi trang: reveal, đếm số, AOS, chữ chạy.
 * ------------------------------------------------------------------ */
function useRouteEffects() {
  const pathname = usePathname();

  useEffect(() => {
    const reduceMotion = prefersReducedMotion();

    /* ---------- Hiện dần khi cuộn tới ---------- */
    const revealIO = new IntersectionObserver(
      (entries) => {
        entries.forEach((e) => {
          if (!e.isIntersecting) return;
          e.target.classList.add('in');
          revealIO.unobserve(e.target);
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
    );

    document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale')
      .forEach((el) => revealIO.observe(el));

    document.querySelectorAll('[data-stagger]').forEach((parent) => {
      const step = parseFloat(parent.dataset.stagger || '80');
      Array.from(parent.children).forEach((child, i) => {
        child.classList.add('reveal');
        child.style.transitionDelay = `${i * step}ms`;
        revealIO.observe(child);
      });
    });

    /* ---------- Đếm số kiểu lò xo ---------- */
    const counterIO = new IntersectionObserver(
      (entries) => {
        entries.forEach((e) => {
          if (!e.isIntersecting) return;
          const el = e.target;
          const target = parseInt(el.dataset.counter || '0', 10);
          const duration = 2200;
          const t0 = performance.now();

          const spring = (p) => {
            if (p >= 1) return 1;
            const c = (2 * Math.PI) / 0.85;
            return Math.pow(2, -10 * p) * Math.sin((p * 10 - 0.75) * c) + 1;
          };

          const step = (t) => {
            const p = Math.min((t - t0) / duration, 1);
            el.textContent = Math.floor(target * spring(p)).toLocaleString('vi-VN');
            if (p < 1) requestAnimationFrame(step);
            else el.textContent = target.toLocaleString('vi-VN');
          };

          requestAnimationFrame(step);
          counterIO.unobserve(el);
        });
      },
      { threshold: 0.4 }
    );
    document.querySelectorAll('[data-counter]').forEach((el) => counterIO.observe(el));

    /* ---------- Nghiêng thẻ 3D + nút nam châm ---------- */
    const pointerFine = window.matchMedia('(hover: hover)').matches;
    const listeners = [];

    if (!reduceMotion && pointerFine) {
      document.querySelectorAll('.tilt-card').forEach((card) => {
        let rafId = null;
        const move = (e) => {
          const r = card.getBoundingClientRect();
          const x = (e.clientX - r.left) / r.width - 0.5;
          const y = (e.clientY - r.top) / r.height - 0.5;
          if (rafId) cancelAnimationFrame(rafId);
          rafId = requestAnimationFrame(() => {
            card.classList.add('is-tilting');
            card.style.transform =
              `perspective(900px) rotateX(${(-y * 6).toFixed(2)}deg) rotateY(${(x * 8).toFixed(2)}deg) translateY(-4px)`;
          });
        };
        const leave = () => {
          card.classList.remove('is-tilting');
          card.style.transform = '';
        };
        card.addEventListener('mousemove', move);
        card.addEventListener('mouseleave', leave);
        listeners.push(() => {
          card.removeEventListener('mousemove', move);
          card.removeEventListener('mouseleave', leave);
        });
      });

      document.querySelectorAll('.magnetic').forEach((btn) => {
        const inner = btn.querySelector('.magnetic-inner') || btn;
        const move = (e) => {
          const r = btn.getBoundingClientRect();
          const x = e.clientX - r.left - r.width / 2;
          const y = e.clientY - r.top - r.height / 2;
          btn.style.transform = `translate(${(x * 0.18).toFixed(1)}px, ${(y * 0.18).toFixed(1)}px)`;
          inner.style.transform = `translate(${(x * 0.1).toFixed(1)}px, ${(y * 0.1).toFixed(1)}px)`;
        };
        const leave = () => {
          btn.style.transform = '';
          inner.style.transform = '';
        };
        btn.addEventListener('mousemove', move);
        btn.addEventListener('mouseleave', leave);
        listeners.push(() => {
          btn.removeEventListener('mousemove', move);
          btn.removeEventListener('mouseleave', leave);
        });
      });
    }

    /* ---------- AOS ---------- */
    import('aos').then(({ default: AOS }) => {
      AOS.init({
        duration: reduceMotion ? 0 : 900,
        easing: 'ease-out-cubic',
        once: true,
        offset: 60,
        disable: () => reduceMotion,
      });
      AOS.refreshHard();
    });

    /* ---------- Tooltip Bootstrap ---------- */
    const bs = window.bootstrap;
    if (bs) {
      document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
        bs.Tooltip.getOrCreateInstance(el, { delay: { show: 200, hide: 50 } });
      });
      document.querySelectorAll('[data-bs-toggle="popover"]').forEach((el) => {
        bs.Popover.getOrCreateInstance(el);
      });
    }

    return () => {
      revealIO.disconnect();
      counterIO.disconnect();
      listeners.forEach((fn) => fn());
    };
  }, [pathname]);
}

export default function ClientEffects() {
  useGlobalEffects();
  useRouteEffects();
  return null;
}
