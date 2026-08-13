'use client';

import Link from 'next/link';
import { useRouter } from 'next/navigation';
import { use, useEffect, useState } from 'react';
import AdminShell from '@/components/admin/AdminShell';
import { adminPut, useAdminRecord } from '@/lib/adminApi';
import { formatDateTime } from '@/lib/format';

const STATUSES = [
  { value: 'moi', label: 'Mới nhận' },
  { value: 'dang_xu_ly', label: 'Đang xử lý' },
  { value: 'da_phan_hoi', label: 'Đã phản hồi' },
  { value: 'huy', label: 'Huỷ' },
];

const BADGE = { yellow: 'badge-yellow', blue: 'badge-blue', green: 'badge-green', gray: 'badge-gray' };

function Row({ label, children }) {
  return (
    <div className="flex">
      <dt className="text-slate-500 uppercase text-xs tracking-widest font-bold w-28 shrink-0">{label}</dt>
      <dd className="text-slate-900 font-semibold">{children}</dd>
    </div>
  );
}

export default function ContactDetailPage({ params }) {
  const { id } = use(params);
  const router = useRouter();
  const { record, loading, error } = useAdminRecord('/admin/contact-messages', id);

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
      await adminPut(`/admin/contact-messages/${id}`, { status, admin_note: note });
      setNotice({ type: 'success', message: 'Đã cập nhật trạng thái.' });
      router.refresh();
    } catch (err) {
      setNotice({ type: 'error', message: err.message });
    } finally {
      setSaving(false);
    }
  };

  return (
    <AdminShell breadcrumb="Tương tác công dân · Phản ánh" pageTitle={record?.subject || 'Phản ánh, kiến nghị'}>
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
              <div className="flex items-center gap-2 mb-3">
                <span className={`badge ${BADGE[record.status_badge] || 'badge-gray'}`}>{record.status_label}</span>
              </div>

              <h2 className="text-xl font-bold text-slate-900">{record.subject}</h2>

              <dl className="mt-5 grid sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
                <Row label="Người gửi">{record.name}</Row>
                <Row label="Email">
                  <a href={`mailto:${record.email}`} style={{ color: '#a8071a' }}>{record.email}</a>
                </Row>
                <Row label="Điện thoại">
                  {record.phone ? <a href={`tel:${record.phone}`} className="font-mono">{record.phone}</a> : '—'}
                </Row>
                <Row label="Thời điểm">{formatDateTime(record.created_at)}</Row>
                <Row label="IP"><span className="font-mono text-slate-700 text-xs">{record.ip}</span></Row>
              </dl>

              <div className="mt-6 pt-6 border-t border-slate-100">
                <h3 className="text-sm font-bold uppercase tracking-widest text-slate-500 mb-3">Nội dung phản ánh</h3>
                <div className="text-slate-800 leading-relaxed whitespace-pre-line">{record.message}</div>
              </div>
            </div>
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
                <Link href="/admin/lien-he" className="btn btn-secondary">Quay lại</Link>
              </div>
            </form>

            <div className="card card-padded">
              <h3 className="font-bold text-slate-900 mb-3">
                <i className="fa-solid fa-reply" style={{ color: '#a8071a' }} /> Phản hồi
              </h3>
              <p className="text-sm text-slate-600 mb-3">
                Hệ thống chưa gửi thư tự động cho công dân. Dùng nút dưới để soạn thư trả lời.
              </p>
              <a
                href={`mailto:${record.email}?subject=${encodeURIComponent('Trả lời: ' + record.subject)}`}
                className="btn btn-secondary w-full justify-center"
              >
                <i className="fa-solid fa-envelope" /> Soạn thư trả lời
              </a>
            </div>
          </aside>
        </div>
      )}
    </AdminShell>
  );
}
