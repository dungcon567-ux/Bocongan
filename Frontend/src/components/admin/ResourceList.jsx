'use client';

import Link from 'next/link';
import { useState } from 'react';
import AdminShell from './AdminShell';
import AdminPagination from './AdminPagination';
import { adminDelete, useAdminList } from '@/lib/adminApi';

/**
 * Bảng danh sách dùng chung cho mọi module quản trị.
 *
 * @param {object}   config              Khai báo module (xem src/config/adminResources.js)
 * @param {Function} [renderRowActions]  Ghi đè cụm nút thao tác của từng dòng
 */
export default function ResourceList({ config, extraFilters = null, initialParams = {} }) {
  const [params, setParams] = useState({ page: 1, ...initialParams });
  const [search, setSearch] = useState(initialParams.s || '');
  const [notice, setNotice] = useState(null);
  const [busyId, setBusyId] = useState(null);

  const { data, meta, loading, error, reload } = useAdminList(config.apiPath, params);

  const setParam = (patch) => setParams((prev) => ({ ...prev, page: 1, ...patch }));

  const submitSearch = (e) => {
    e.preventDefault();
    setParam({ s: search });
  };

  const remove = async (row) => {
    const label = config.rowLabel ? config.rowLabel(row) : row.title || row.name || `#${row.id}`;
    if (!window.confirm(`Xoá ${config.singular} "${label}"?`)) return;

    setBusyId(row.id);
    setNotice(null);

    try {
      await adminDelete(`${config.apiPath}/${row.id}`);
      setNotice({ type: 'success', message: `Đã xoá ${config.singular}.` });
      reload();
    } catch (err) {
      setNotice({ type: 'error', message: err.message });
    } finally {
      setBusyId(null);
    }
  };

  const hasFilter = Boolean(params.s) || Object.keys(initialParams).some((k) => params[k] && k !== 'page');

  return (
    <AdminShell breadcrumb={config.breadcrumb} pageTitle={config.pageTitle || `Quản lý ${config.singular}`}>
      {notice && (
        <div className={`alert alert-${notice.type === 'success' ? 'success' : 'error'} mb-5`}>
          <i className={`fa-solid ${notice.type === 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation'} mt-0.5`} />
          <div>{notice.message}</div>
        </div>
      )}

      <div className="card overflow-hidden">
        <div className="p-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
          <form onSubmit={submitSearch} className="flex flex-wrap items-center gap-2 flex-1 min-w-0">
            {config.searchable !== false && (
              <div className="relative flex-1 min-w-[200px] max-w-md">
                <i className="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm" />
                <input
                  type="text"
                  value={search}
                  onChange={(e) => setSearch(e.target.value)}
                  placeholder={config.searchPlaceholder || 'Tìm kiếm...'}
                  className="form-input pl-9"
                />
              </div>
            )}

            {extraFilters?.({ params, setParam })}

            <button type="submit" className="btn btn-secondary"><i className="fa-solid fa-filter" /> Lọc</button>

            {hasFilter && (
              <button
                type="button"
                className="btn btn-ghost text-xs"
                onClick={() => {
                  setSearch('');
                  setParams({ page: 1 });
                }}
              >
                Xoá lọc
              </button>
            )}
          </form>

          {config.canCreate !== false && (
            <Link href={`${config.basePath}/moi`} className="btn btn-primary">
              <i className="fa-solid fa-plus" /> {config.newLabel || `Thêm ${config.singular}`}
            </Link>
          )}
        </div>

        {error && (
          <div className="p-6 text-center text-rose-600">
            <i className="fa-solid fa-triangle-exclamation mr-2" />{error}
          </div>
        )}

        <div className="table-wrap">
          <table className="table table-cards">
            <thead>
              <tr>
                {config.columns.map((col) => (
                  <th key={col.key || col.label} className={col.thClass}>{col.label}</th>
                ))}
                <th className="text-right">Thao tác</th>
              </tr>
            </thead>
            <tbody>
              {loading && (
                <tr>
                  <td colSpan={config.columns.length + 1} className="text-center py-12 text-slate-500">
                    <i className="fa-solid fa-spinner fa-spin text-2xl" />
                  </td>
                </tr>
              )}

              {!loading && data.length === 0 && (
                <tr>
                  <td colSpan={config.columns.length + 1} className="text-center py-12 text-slate-500">
                    <i className="fa-solid fa-folder-open text-4xl text-slate-300 mb-3" />
                    <p>Chưa có dữ liệu.</p>
                    {config.canCreate !== false && (
                      <Link href={`${config.basePath}/moi`} className="btn btn-primary mt-4 inline-flex">
                        <i className="fa-solid fa-plus" /> Tạo mục đầu tiên
                      </Link>
                    )}
                  </td>
                </tr>
              )}

              {!loading &&
                data.map((row) => (
                  <tr key={row.id}>
                    {config.columns.map((col) => (
                      <td key={col.key || col.label} className={col.tdClass} data-label={col.label}>
                        {col.render(row)}
                      </td>
                    ))}
                    <td className="text-right" data-label="Thao tác">
                      <div className="inline-flex items-center gap-1">
                        {config.publicUrl && (
                          <a
                            href={config.publicUrl(row)}
                            target="_blank"
                            rel="noopener"
                            className="btn btn-ghost px-2 py-1.5"
                            title="Xem"
                          >
                            <i className="fa-solid fa-eye" />
                          </a>
                        )}
                        {config.canEdit !== false && (
                          <Link href={`${config.basePath}/${row.id}`} className="btn btn-secondary px-2 py-1.5" title="Sửa">
                            <i className="fa-solid fa-pen-to-square" />
                          </Link>
                        )}
                        <button
                          type="button"
                          onClick={() => remove(row)}
                          disabled={busyId === row.id}
                          className="btn btn-danger px-2 py-1.5"
                          title="Xoá"
                        >
                          <i className={busyId === row.id ? 'fa-solid fa-spinner fa-spin' : 'fa-solid fa-trash'} />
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
