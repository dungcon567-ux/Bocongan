'use client';

import Link from 'next/link';
import { useRouter } from 'next/navigation';
import { use, useEffect, useState } from 'react';
import AdminShell from '@/components/admin/AdminShell';
import AttachmentList from '@/components/admin/AttachmentList';
import { adminPut, useAdminRecord } from '@/lib/adminApi';
import { formatDateTime } from '@/lib/format';

const STATUSES = [
  { value: 'moi', label: 'Mới tiếp nhận' },
  { value: 'dang_xu_ly', label: 'Đang xử lý' },
  { value: 'da_xu_ly', label: 'Đã xử lý' },
  { value: 'huy', label: 'Huỷ' },
];

const BADGE = { yellow: 'badge-yellow', blue: 'badge-blue', green: 'badge-green', gray: 'badge-gray' };

function Row({ label, children, width = 'w-32' }) {
  return (
    <div className="flex">
      <dt className={`text-slate-500 uppercase text-xs tracking-widest font-bold ${width} shrink-0`}>{label}</dt>
      <dd className="text-slate-900 font-semibold">{children}</dd>
    </div>
  );
}

export default function CrimeReportDetailPage({ params }) {
  const { id } = use(params);
  const router = useRouter();
  const { record, loading, error } = useAdminRecord('/admin/crime-reports', id);

  const [status, setStatus] = useState('moi');
  const [note, setNote] = useState('');
  const [saving, setSaving] = useState(false);
  const [notice, setNotice] = useState(null);

  useEffect(() => {
    if (!record) return;
    setStatus(record.status);
    setNote(record.admin_note || '');
  }, [record]);

  const save = async (e) => {
    e.preventDefault();
    setSaving(true);
    setNotice(null);

    try {
      await adminPut(`/admin/crime-reports/${id}`, { status, admin_note: note });
      setNotice({ type: 'success', message: 'Đã cập nhật trạng thái.' });
      router.refresh();
    } catch (err) {
      setNotice({ type: 'error', message: err.message });
    } finally {
      setSaving(false);
    }
  };

  const title = record ? `Hồ sơ ${record.case_no}` : 'Hồ sơ tố giác';

  return (
    <AdminShell breadcrumb="Tương tác công dân · Tố giác" pageTitle={title}>
      {notice && (
        <div className={`alert alert-${notice.type === 'success' ? 'success' : 'error'} mb-5`}>
          <i className={`fa-solid ${notice.type === 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation'} mt-0.5`} />
          <div>{notice.message}</div>
        </div>
      )}

      {error && <div className="alert alert-error"><i className="fa-solid fa-triangle-exclamation mt-0.5" /><div>{error}</div></div>}

      {loading && (
        <div className="card card-padded text-center" style={{ padding: '3rem' }}>
          <i className="fa-solid fa-spinner fa-spin text-2xl" style={{ color: 'var(--ax-gold)' }} />
        </div>
      )}

      {record && (
        <div className="grid lg:grid-cols-3 gap-5">
          <div className="lg:col-span-2 space-y-5">
            <div className="card card-padded">
              <div className="flex items-center gap-2 mb-3 flex-wrap">
                <span className="badge badge-blue">{record.category_label}</span>
                <span className={`badge ${BADGE[record.status_badge] || 'badge-gray'}`}>{record.status_label}</span>
                {record.anonymous && (
                  <span className="badge badge-gray"><i className="fa-solid fa-user-secret text-[8px]" /> Ẩn danh</span>
                )}
              </div>

              <div className="font-mono font-bold text-sm mb-2" style={{ color: '#a8071a' }}>{record.case_no}</div>
              <h2 className="text-xl font-bold text-slate-900">{record.subject}</h2>

              <dl className="mt-5 grid sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
                {record.location && <Row label="Địa điểm">{record.location}</Row>}
                {record.happened_at && <Row label="Thời điểm">{formatDateTime(record.happened_at)}</Row>}
                <Row label="Tiếp nhận">{formatDateTime(record.created_at)}</Row>
                <Row label="IP"><span className="font-mono text-slate-700 text-xs">{record.ip}</span></Row>
              </dl>

              <div className="mt-6 pt-6 border-t border-slate-100">
                <h3 className="text-sm font-bold uppercase tracking-widest text-slate-500 mb-3">Nội dung tố giác</h3>
                <div className="text-slate-800 leading-relaxed whitespace-pre-line">{record.content}</div>
              </div>
            </div>

            <div className="card card-padded">
              <h3 className="font-bold text-slate-900 mb-4">
                <i className="fa-solid fa-paperclip" style={{ color: '#a8071a' }} /> Tệp đính kèm
              </h3>
              <AttachmentList reportId={record.id} attachments={record.attachments || []} />
            </div>

            {!record.anonymous && (
              <div className="card card-padded">
                <h3 className="font-bold text-slate-900 mb-4">
                  <i className="fa-solid fa-user" style={{ color: '#a8071a' }} /> Người tố giác
                </h3>
                <dl className="grid sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
                  <Row label="Họ tên" width="w-24">{record.reporter_name || '—'}</Row>
                  <Row label="SĐT" width="w-24"><span className="font-mono">{record.reporter_phone || '—'}</span></Row>
                  <Row label="Email" width="w-24">{record.reporter_email || '—'}</Row>
                  <Row label="Địa chỉ" width="w-24">{record.reporter_address || '—'}</Row>
                </dl>
              </div>
            )}
          </div>

          <aside className="space-y-5">
            <form onSubmit={save} className="card card-padded">
              <h3 className="font-bold text-slate-900 mb-4">
                <i className="fa-solid fa-clipboard-check" style={{ color: '#a8071a' }} /> Xử lý
              </h3>

              <label className="form-label">Trạng thái</label>
              <select value={status} onChange={(e) => setStatus(e.target.value)} className="form-select">
                {STATUSES.map((s) => (
                  <option key={s.value} value={s.value}>{s.label}</option>
                ))}
              </select>

              <label className="form-label mt-4">Ghi chú nội bộ</label>
              <textarea
                value={note}
                onChange={(e) => setNote(e.target.value)}
                rows={6}
                maxLength={2000}
                className="form-textarea"
                placeholder="Ghi chú quá trình xử lý..."
              />

              <div className="mt-5 flex gap-2">
                <button type="submit" disabled={saving} className="btn btn-primary flex-1 justify-center">
                  <i className={saving ? 'fa-solid fa-spinner fa-spin' : 'fa-solid fa-save'} /> Cập nhật
                </button>
                <Link href="/admin/to-giac" className="btn btn-secondary">Quay lại</Link>
              </div>
            </form>
          </aside>
        </div>
      )}
    </AdminShell>
  );
}
