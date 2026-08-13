'use client';

import Link from 'next/link';
import { Suspense, useState } from 'react';
import { useSearchParams } from 'next/navigation';
import AdminShell from '@/components/admin/AdminShell';
import AdminPagination from '@/components/admin/AdminPagination';
import { adminDelete, useAdminList } from '@/lib/adminApi';
import { formatDateTime } from '@/lib/format';

const STATUSES = [
  { value: 'moi', label: 'Mới tiếp nhận' },
  { value: 'dang_xu_ly', label: 'Đang xử lý' },
  { value: 'da_xu_ly', label: 'Đã xử lý' },
  { value: 'huy', label: 'Huỷ' },
];

const BADGE = { yellow: 'badge-yellow', blue: 'badge-blue', green: 'badge-green', gray: 'badge-gray' };

function CrimeReportList() {
  const searchParams = useSearchParams();
  const [params, setParams] = useState({ page: 1, status: searchParams.get('status') || '' });
  const [search, setSearch] = useState('');
  const [notice, setNotice] = useState(null);

  const { data, meta, loading, error, reload } = useAdminList('/admin/crime-reports', params);

  const remove = async (row) => {
    if (!window.confirm(`Xoá tin báo ${row.case_no}?`)) return;
    try {
      await adminDelete(`/admin/crime-reports/${row.id}`);
      setNotice({ type: 'success', message: 'Đã xoá tin báo.' });
      reload();
    } catch (err) {
      setNotice({ type: 'error', message: err.message });
    }
  };

  return (
    <AdminShell breadcrumb="Tương tác công dân" pageTitle="Tố giác tội phạm">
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
                placeholder="Tìm theo tiêu đề hoặc mã hồ sơ..."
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
                <th>Mã hồ sơ</th>
                <th>Tiêu đề</th>
                <th className="hidden md:table-cell">Loại</th>
                <th className="text-center">Trạng thái</th>
                <th className="text-right whitespace-nowrap hidden lg:table-cell">Tiếp nhận</th>
                <th className="text-right">Thao tác</th>
              </tr>
            </thead>
            <tbody>
              {loading && (
                <tr><td colSpan={6} className="text-center py-12 text-slate-500"><i className="fa-solid fa-spinner fa-spin text-2xl" /></td></tr>
              )}

              {!loading && data.length === 0 && (
                <tr>
                  <td colSpan={6} className="text-center py-12 text-slate-500">
                    <i className="fa-solid fa-inbox text-4xl text-slate-300 mb-3" />
                    <p>Chưa có tin báo nào.</p>
                  </td>
                </tr>
              )}

              {!loading &&
                data.map((r) => (
                  <tr key={r.id}>
                    <td data-label="Mã hồ sơ" className="font-mono text-sm font-semibold whitespace-nowrap" style={{ color: '#a8071a' }}>
                      {r.case_no}
                    </td>
                    <td data-label="Tiêu đề" className="cell-full">
                      <Link href={`/admin/to-giac/${r.id}`} className="font-semibold text-slate-900 line-clamp-2">
                        {r.subject}
                      </Link>
                      {r.anonymous && (
                        <div className="mt-1">
                          <span className="badge badge-gray"><i className="fa-solid fa-user-secret text-[8px]" /> Ẩn danh</span>
                        </div>
                      )}
                    </td>
                    <td data-label="Loại" className="hidden md:table-cell">
                      <span className="badge badge-blue">{r.category_label}</span>
                    </td>
                    <td data-label="Trạng thái" className="text-center">
                      <span className={`badge ${BADGE[r.status_badge] || 'badge-gray'}`}>{r.status_label}</span>
                    </td>
                    <td data-label="Tiếp nhận" className="text-right text-xs text-slate-500 whitespace-nowrap hidden lg:table-cell">
                      {formatDateTime(r.created_at)}
                    </td>
                    <td data-label="Thao tác" className="text-right">
                      <div className="inline-flex items-center gap-1">
                        <Link href={`/admin/to-giac/${r.id}`} className="btn btn-secondary px-2 py-1.5" title="Xem & xử lý">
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
      <CrimeReportList />
    </Suspense>
  );
}
