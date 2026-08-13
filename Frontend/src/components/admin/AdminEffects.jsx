'use client';

import { usePathname } from 'next/navigation';
import { useEffect } from 'react';

/** Hiệu ứng riêng của khu quản trị: đếm số + vệt con trỏ vàng. */
export default function AdminEffects() {
  const pathname = usePathname();

  // Vệt con trỏ dựng một lần cho cả phiên.
  useEffect(() => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

    const dots = document.querySelectorAll('.trail-dot-a');
    if (!dots.length) return;

    let mx = window.innerWidth / 2;
    let my = window.innerHeight / 2;
    let frame = null;
    const positions = Array.from(dots, () => ({ x: mx, y: my }));

    const onMove = (e) => {
      mx = e.clientX;
      my = e.clientY;
    };
    const onLeave = () => dots.forEach((d) => { d.style.opacity = '0'; });
    const onEnter = () => dots.forEach((d) => d.style.removeProperty('opacity'));

    window.addEventListener('mousemove', onMove, { passive: true });
    document.addEventListener('mouseleave', onLeave);
    document.addEventListener('mouseenter', onEnter);

    const loop = () => {
      let prevX = mx;
      let prevY = my;
      for (let i = 0; i < dots.length; i++) {
        const speed = 0.45 - i * 0.04;
        positions[i].x += (prevX - positions[i].x) * speed;
        positions[i].y += (prevY - positions[i].y) * speed;
        dots[i].style.transform =
          `translate(${positions[i].x.toFixed(1)}px, ${positions[i].y.toFixed(1)}px) translate(-50%, -50%)`;
        prevX = positions[i].x;
        prevY = positions[i].y;
      }
      frame = requestAnimationFrame(loop);
    };
    frame = requestAnimationFrame(loop);

    return () => {
      window.removeEventListener('mousemove', onMove);
      document.removeEventListener('mouseleave', onLeave);
      document.removeEventListener('mouseenter', onEnter);
      if (frame) cancelAnimationFrame(frame);
    };
  }, []);

  // Đếm số chạy lại mỗi khi đổi trang (dashboard render lại các thẻ số).
  useEffect(() => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((e) => {
          if (!e.isIntersecting) return;
          const el = e.target;
          const target = parseInt(el.dataset.counter || '0', 10);
          const duration = 1800;
          const t0 = performance.now();

          const step = (t) => {
            const p = Math.min((t - t0) / duration, 1);
            const eased = 1 - Math.pow(1 - p, 4);
            el.textContent = Math.floor(target * eased).toLocaleString('vi-VN');
            if (p < 1) requestAnimationFrame(step);
          };

          requestAnimationFrame(step);
          io.unobserve(el);
        });
      },
      { threshold: 0.4 }
    );

    // Chờ một nhịp để dữ liệu tải xong mới gắn observer.
    const timer = setTimeout(() => {
      document.querySelectorAll('[data-counter]').forEach((el) => io.observe(el));
    }, 300);

    return () => {
      clearTimeout(timer);
      io.disconnect();
    };
  }, [pathname]);

  return (
    <>
      {[1, 2, 3, 4, 5, 6, 7, 8].map((i) => (
        <div key={i} className={`trail-dot-a t${i}`} aria-hidden="true" />
      ))}
    </>
  );
}
