'use client';

import { useEffect } from 'react';

/**
 * Đăng ký service worker cho phần công khai.
 *
 * Chỉ chạy ở bản production: ở chế độ dev, service worker sẽ cache nhầm các
 * chunk tạm của Next và làm hot-reload không ăn.
 */
export default function ServiceWorkerRegister() {
  useEffect(() => {
    if (process.env.NODE_ENV !== 'production') return;
    if (!('serviceWorker' in navigator)) return;

    const register = () => {
      navigator.serviceWorker
        .register('/sw.js')
        .catch((err) => console.warn('Không đăng ký được service worker:', err));
    };

    if (document.readyState === 'complete') register();
    else window.addEventListener('load', register, { once: true });
  }, []);

  return null;
}
