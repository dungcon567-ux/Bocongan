'use client';

import { useRouter } from 'next/navigation';
import { useEffect, useState } from 'react';

export default function SearchHero({ initialQuery = '' }) {
  const router = useRouter();
  const [q, setQ] = useState(initialQuery);

  useEffect(() => {
    setQ(initialQuery);
  }, [initialQuery]);

  const submit = (e) => {
    e.preventDefault();
    const term = q.trim();
    router.push(term ? `/tim-kiem?q=${encodeURIComponent(term)}` : '/tim-kiem');
  };

  return (
    <form onSubmit={submit} className="search-form" data-aos="fade-up">
      <i className="fa-solid fa-magnifying-glass" />
      <input
        name="q"
        value={q}
        onChange={(e) => setQ(e.target.value)}
        placeholder="Nhập từ khoá: tin tức, văn bản, dịch vụ, đơn vị..."
        autoFocus
        aria-label="Từ khoá tìm kiếm"
      />
      <button type="submit" className="dx-btn dx-btn-primary">Tìm kiếm</button>
    </form>
  );
}
