'use client';

import { useEffect, useState } from 'react';

export default function ShareButtons({ title }) {
  const [url, setUrl] = useState('');
  const [copied, setCopied] = useState(false);

  // Lấy URL sau khi mount để chuỗi render trên máy chủ và trình duyệt giống nhau.
  useEffect(() => {
    setUrl(window.location.href);
  }, []);

  const copy = async () => {
    try {
      await navigator.clipboard.writeText(window.location.href);
      setCopied(true);
      setTimeout(() => setCopied(false), 1500);
    } catch {
      /* trình duyệt chặn clipboard — bỏ qua */
    }
  };

  const encodedUrl = encodeURIComponent(url);
  const encodedTitle = encodeURIComponent(title || '');

  return (
    <div className="article-share" data-aos="fade-up">
      <span><i className="fa-solid fa-share-nodes" /> Chia sẻ bài viết</span>

      <div className="share-btns">
        <a
          href={`https://www.facebook.com/sharer/sharer.php?u=${encodedUrl}`}
          target="_blank"
          rel="noopener"
          className="share-btn"
          title="Facebook"
        >
          <i className="fa-brands fa-facebook-f" />
        </a>
        <a
          href={`https://twitter.com/intent/tweet?url=${encodedUrl}&text=${encodedTitle}`}
          target="_blank"
          rel="noopener"
          className="share-btn"
          title="X"
        >
          <i className="fa-brands fa-x-twitter" />
        </a>
        <a
          href={`https://t.me/share/url?url=${encodedUrl}&text=${encodedTitle}`}
          target="_blank"
          rel="noopener"
          className="share-btn"
          title="Telegram"
        >
          <i className="fa-brands fa-telegram" />
        </a>
        <button type="button" className="share-btn" onClick={copy} title="Sao chép liên kết">
          <i className={copied ? 'fa-solid fa-check' : 'fa-solid fa-link'} />
        </button>
      </div>
    </div>
  );
}
