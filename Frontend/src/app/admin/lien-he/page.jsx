'use client';

import Link from 'next/link';
import { Suspense, useState } from 'react';
import { useSearchParams } from 'next/navigation';
import AdminShell from '@/components/admin/AdminShell';
import AdminPagination from '@/components/admin/AdminPagination';
import { adminDelete, useAdminList } from '@/lib/adminApi';
import { formatDateTime, excerpt } from '@/lib/format';

const STATUSES = [
  { value: 'moi', label: 'Mới nhận' },
  { value: 'dang_xu_ly', label: 'Đang xử lý' },
  { value: 'da_phan_hoi', label: 'Đã phản hồi' },
  { value: 'huy', label: 'Huỷ' },
];

const BADGE = { yellow: 'badge-yellow', blue: 'badge-blue', green: 'badge-green', gray: 'badge-gray' };

function ContactList() {
  const searchParams = useSearchParams();
  const [params, setParams] = useState({ page: 1, status: searchParams.get('status') || '' });
  const [search, setSearch] = useState('');
  const [notice, setNotice] = useState(null);

  const { data, meta, loading, error, reload } = useAdminList('/admin/contact-messages', params);

  const remove = async (row) => {
    if (!window.confirm(`Xoá phản ánh "${row.subject}"?`)) return;
    try {
      await adminDelete(`/admin/contact-messages/${row.id}`);
      setNotice({ type: 'success', message: 'Đã xoá phản ánh.' });
      reload();
    } catch (err) {
      setNotice({ type: 'error', message: err.message });
    }
  };

  return (
    <AdminShell breadcrumb="Tương tác công dân" pageTitle="Phản ánh, kiến nghị">
      {notice && (
        <div className={`alert alert-${notice.type === 'success' ? 'success' : 'error'} mb-5`}>
          <i className={`fa-solid ${notice.type === 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation'} mt-0.5`} />
          <div>{notice.message}</div>
        </div>
      )}

      <div className="card overflow-hidden">
        <div className="p-4 border-b border-slate-100 flex flex-wrap items-center gap-2">
          <form
            onSubmit={(e) => {
              e.preventDefault();
              setParams((p) => ({ ...p, page: 1, s: search }));
            }}
            className="flex flex-wrap items-center gap-2 flex-1 min-w-0"
          >
            <div className="relative flex-1 min-w-[200px] max-w-md">
              <i className="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm" />
              <input
                type="text"
                value={search}
                onChange={(e) => setSearch(e.target.value)}
                placeholder="Tìm theo chủ đề, tên hoặc email..."
                className="form-input pl-9"
              />
            </div>

            <select
              className="form-select w-auto"
              value={params.status || ''}
              onChange={(e) => setParams((p) => ({ ...p, page: 1, status: e.target.value }))}
            >
              <option value="">Tất cả trạng thái</option>
              {STATUSES.map((s) => (
                <option key={s.value} value={s.value}>{s.label}</option>
              ))}
            </select>

            <button type="submit" className="btn btn-secondary"><i className="fa-solid fa-filter" /> Lọc</button>
          </form>
        </div>

        {error && <div className="p-6 text-center text-rose-600">{error}</div>}

        <div className="table-wrap">
          <table className="table table-cards">
            <thead>
              <tr>
                <th>Chủ đề</th>
                <th className="hidden md:table-cell">Người gửi</th>
                <th className="text-center">Trạng thái</th>
                <th className="text-right whitespace-nowrap hidden lg:table-cell">Thời điểm</th>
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
                    <i className="fa-regular fa-comments text-4xl text-slate-300 mb-3" />
                    <p>Chưa có phản ánh nào.</p>
                  </td>
                </tr>
              )}

              {!loading &&
                data.map((r) => (
                  <tr key={r.id}>
                    <td data-label="Chủ đề" className="cell-full">
                      <Link href={`/admin/lien-he/${r.id}`} className="font-semibold text-slate-900 line-clamp-1">
                        {r.subject}
                      </Link>
                      <div className="text-xs text-slate-500 mt-1 line-clamp-1">{excerpt(r.message, 90)}</div>
                    </td>
                    <td data-label="Người gửi" className="hidden md:table-cell">
                      <div className="text-sm font-semibold text-slate-800">{r.name}</div>
                      <div className="text-xs text-slate-500">{r.email}</div>
                    </td>
                    <td data-label="Trạng thái" className="text-center">
                      <span className={`badge ${BADGE[r.status_badge] || 'badge-gray'}`}>{r.status_label}</span>
                    </td>
                    <td data-label="Thời điểm" className="text-right text-xs text-slate-500 whitespace-nowrap hidden lg:table-cell">
                      {formatDateTime(r.created_at)}
                    </td>
                    <td data-label="Thao tác" className="text-right">
                      <div className="inline-flex items-center gap-1">
                        <Link href={`/admin/lien-he/${r.id}`} className="btn btn-secondary px-2 py-1.5" title="Xem & xử lý">
                          <i className="fa-solid fa-pen-to-square" />
                        </Link>
                        <button type="button" onClick={() => remove(r)} className="btn btn-danger px-2 py-1.5" title="Xoá">
                          <i className="fa-solid fa-trash" />
                        </button>
                      </div>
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

export default function Page() {
  return (
    <Suspense fallback={null}>
      <ContactList />
    </Suspense>
  );
}
