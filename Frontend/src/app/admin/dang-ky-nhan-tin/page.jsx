'use client';

import { useState } from 'react';
import AdminShell from '@/components/admin/AdminShell';
import AdminPagination from '@/components/admin/AdminPagination';
import { adminDelete, useAdminList } from '@/lib/adminApi';
import { getToken } from '@/lib/auth';
import { API_BASE } from '@/lib/api';
import { formatDateTime } from '@/lib/format';

export default function SubscribersPage() {
  const [params, setParams] = useState({ page: 1 });
  const [search, setSearch] = useState('');
  const [notice, setNotice] = useState(null);
  const [exporting, setExporting] = useState(false);

  const { data, meta, loading, error, reload } = useAdminList('/admin/subscribers', params);

  const remove = async (row) => {
    if (!window.confirm(`Huỷ đăng ký của "${row.email}"?`)) return;
    try {
      await adminDelete(`/admin/subscribers/${row.id}`);
      setNotice({ type: 'success', message: 'Đã huỷ đăng ký.' });
      reload();
    } catch (err) {
      setNotice({ type: 'error', message: err.message });
    }
  };

  /** Tải CSV: phải gọi kèm token nên không dùng link trực tiếp được. */
  const exportCsv = async () => {
    setExporting(true);
    setNotice(null);

    try {
      const res = await fetch(`${API_BASE}/admin/subscribers/export`, {
        headers: { Authorization: `Bearer ${getToken()}` },
      });
      if (!res.ok) throw new Error(`Không tải được tệp (lỗi ${res.status}).`);

      const blob = await res.blob();
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = `subscribers-${new Date().toISOString().slice(0, 10)}.csv`;
      document.body.appendChild(a);
      a.click();
      a.remove();
      URL.revokeObjectURL(url);
    } catch (err) {
      setNotice({ type: 'error', message: err.message });
    } finally {
      setExporting(false);
    }
  };

  return (
    <AdminShell breadcrumb="Tương tác công dân" pageTitle="Đăng ký nhận tin">
      {notice && (
        <div className={`alert alert-${notice.type === 'success' ? 'success' : 'error'} mb-5`}>
          <i className={`fa-solid ${notice.type === 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation'} mt-0.5`} />
          <div>{notice.message}</div>
        </div>
      )}

      <div className="card overflow-hidden">
        <div className="p-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
          <form
            onSubmit={(e) => {
              e.preventDefault();
              setParams({ page: 1, s: search });
            }}
            className="flex items-center gap-2 flex-1 min-w-0"
          >
            <div className="relative flex-1 min-w-[200px] max-w-md">
              <i className="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm" />
              <input
                type="text"
                value={search}
                onChange={(e) => setSearch(e.target.value)}
                placeholder="Tìm theo email..."
                className="form-input pl-9"
              />
            </div>
            <button type="submit" className="btn btn-secondary"><i className="fa-solid fa-filter" /> Lọc</button>
          </form>

          <button type="button" onClick={exportCsv} disabled={exporting} className="btn btn-primary">
            <i className={exporting ? 'fa-solid fa-spinner fa-spin' : 'fa-solid fa-file-csv'} /> Xuất CSV
          </button>
        </div>

        {error && <div className="p-6 text-center text-rose-600">{error}</div>}

        <div className="table-wrap">
          <table className="table table-cards">
            <thead>
              <tr>
                <th>Email</th>
                <th className="hidden md:table-cell">Tên</th>
                <th className="text-center">Trạng thái</th>
                <th className="text-right whitespace-nowrap hidden lg:table-cell">Đăng ký lúc</th>
                <th className="text-right">Thao tác</th>
              </tr>
            </thead>
            <tbody>
              {loading && (
                <tr><td colSpan={5} className="text-center py-12 text-slate-500"><i className="fa-solid fa-spinner fa-spin text-2xl" /></td></tr>
              )}

              {!loading && data.length === 0 && (
                <tr>
                  <td colSpan={5} className="text-center py-12 text-slate-500">
                    <i className="fa-regular fa-envelope-open text-4xl text-slate-300 mb-3" />
                    <p>Chưa có người đăng ký.</p>
                  </td>
                </tr>
              )}

              {!loading &&
                data.map((s) => (
                  <tr key={s.id}>
                    <td data-label="Email" className="cell-full font-semibold text-slate-900">{s.email}</td>
                    <td data-label="Tên" className="hidden md:table-cell text-slate-600">{s.name || '—'}</td>
                    <td data-label="Trạng thái" className="text-center">
                      {s.is_active
                        ? <span className="badge badge-green">Hoạt động</span>
                        : <span className="badge badge-gray">Tắt</span>}
                    </td>
                    <td data-label="Đăng ký lúc" className="text-right text-xs text-slate-500 whitespace-nowrap hidden lg:table-cell">
                      {formatDateTime(s.created_at)}
                    </td>
                    <td data-label="Thao tác" className="text-right">
                      <button type="button" onClick={() => remove(s)} className="btn btn-danger px-2 py-1.5" title="Huỷ đăng ký">
                        <i className="fa-solid fa-trash" />
                      </button>
                    </td>
                  </tr>
                ))}
            </tbody>
          </table>
        </div>

        <AdminPagination meta={meta} onChange={(page) => setParams((p) => ({ ...p, page }))} />
      </div>
    </AdminShell>
  );
}
