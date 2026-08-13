'use client';

import { useRouter } from 'next/navigation';
import { useState } from 'react';

export default function DocumentFilter({ types = {}, statuses = {}, years = [], initial = {} }) {
  const router = useRouter();
  const [form, setForm] = useState({
    s: initial.s || '',
    type: initial.type || '',
    status: initial.status || '',
    year: initial.year || '',
  });

  const update = (key) => (e) => setForm((prev) => ({ ...prev, [key]: e.target.value }));

  const submit = (e) => {
    e.preventDefault();
    const params = new URLSearchParams();
    Object.entries(form).forEach(([k, v]) => {
      if (v) params.set(k, v);
    });
    const qs = params.toString();
    router.push(qs ? `/van-ban?${qs}` : '/van-ban');
  };

  return (
    <form onSubmit={submit} className="doc-filter dx-card dx-card--pad" style={{ padding: '1.5rem' }} data-aos="fade-up">
      <div className="row g-3">
        <div className="col-lg-5">
          <label className="dx-label">Tìm kiếm</label>
          <div className="position-relative">
            <i
              className="fa-solid fa-magnifying-glass position-absolute"
              style={{ left: 14, top: '50%', transform: 'translateY(-50%)', color: 'rgba(255,255,255,.4)', fontSize: 13, zIndex: 2 }}
            />
            <input
              name="s"
              value={form.s}
              onChange={update('s')}
              placeholder="Theo tiêu đề hoặc số hiệu (vd: 02/2025)..."
              className="dx-input"
              style={{ paddingLeft: 38 }}
            />
          </div>
        </div>

        <div className="col-lg-3 col-md-6">
          <label className="dx-label">Loại văn bản</label>
          <select name="type" value={form.type} onChange={update('type')} className="dx-select">
            <option value="">Tất cả</option>
            {Object.entries(types).map(([k, v]) => (
              <option key={k} value={k}>{v}</option>
            ))}
          </select>
        </div>

        <div className="col-lg-2 col-md-3 col-6">
          <label className="dx-label">Trạng thái</label>
          <select name="status" value={form.status} onChange={update('status')} className="dx-select">
            <option value="">Tất cả</option>
            {Object.entries(statuses).map(([k, v]) => (
              <option key={k} value={k}>{v.label}</option>
            ))}
          </select>
        </div>

        <div className="col-lg-1 col-md-3 col-6">
          <label className="dx-label">Năm</label>
          <select name="year" value={form.year} onChange={update('year')} className="dx-select">
            <option value="">—</option>
            {years.map((y) => (
              <option key={y} value={y}>{y}</option>
            ))}
          </select>
        </div>

        <div className="col-lg-1 d-flex align-items-end">
          <button
            type="submit"
            className="dx-btn dx-btn-primary w-100"
            style={{ justifyContent: 'center', padding: '.9rem .6rem' }}
            aria-label="Lọc"
          >
            <i className="fa-solid fa-filter" />
          </button>
        </div>
      </div>
    </form>
  );
}
