'use client';

import { useRouter } from 'next/navigation';
import { useState } from 'react';

export default function SidebarSearch({ placeholder = 'Nhập từ khoá...' }) {
  const router = useRouter();
  const [q, setQ] = useState('');

  const submit = (e) => {
    e.preventDefault();
    const term = q.trim();
    if (!term) return;
    router.push(`/tim-kiem?q=${encodeURIComponent(term)}`);
  };

  return (
    <form onSubmit={submit}>
      <input
        name="q"
        value={q}
        onChange={(e) => setQ(e.target.value)}
        placeholder={placeholder}
        className="dx-input"
        aria-label="Từ khoá tìm kiếm"
      />
      <button type="submit" className="dx-btn dx-btn-primary mt-3 w-100" style={{ justifyContent: 'center' }}>
        <i className="fa-solid fa-magnifying-glass" /> Tìm kiếm
      </button>
    </form>
  );
}
