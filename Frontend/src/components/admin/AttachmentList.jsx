'use client';

import { useState } from 'react';
import { API_BASE } from '@/lib/api';
import { getToken } from '@/lib/auth';

function humanSize(bytes) {
  if (!bytes && bytes !== 0) return '';
  if (bytes < 1024) return `${bytes} B`;
  if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(0)} KB`;
  return `${(bytes / 1024 / 1024).toFixed(1)} MB`;
}

function iconFor(mime) {
  if (mime === 'application/pdf') return 'fa-file-pdf';
  if (mime?.startsWith('image/')) return 'fa-file-image';
  return 'fa-file';
}

/**
 * Tệp đính kèm nằm ngoài thư mục public nên không thể dùng thẻ <a href> thường —
 * phải gọi API kèm token rồi tạo blob để tải xuống.
 */
export default function AttachmentList({ reportId, attachments = [] }) {
  const [busy, setBusy] = useState(null);
  const [error, setError] = useState(null);

  const download = async (item) => {
    setBusy(item.index);
    setError(null);

    try {
      const res = await fetch(
        `${API_BASE}/admin/crime-reports/${reportId}/attachments/${item.index}`,
        { headers: { Authorization: `Bearer ${getToken()}` } }
      );
      if (!res.ok) throw new Error(`Không tải được tệp (lỗi ${res.status}).`);

      const blob = await res.blob();
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = item.name || `tep-${item.index}`;
      document.body.appendChild(a);
      a.click();
      a.remove();
      URL.revokeObjectURL(url);
    } catch (err) {
      setError(err.message);
    } finally {
      setBusy(null);
    }
  };

  if (!attachments.length) {
    return (
      <p className="text-sm text-slate-500 m-0">
        <i className="fa-regular fa-folder-open mr-2" />
        Tin báo không có tệp đính kèm.
      </p>
    );
  }

  return (
    <>
      {error && (
        <div className="alert alert-error mb-3">
          <i className="fa-solid fa-triangle-exclamation mt-0.5" />
          <div>{error}</div>
        </div>
      )}

      <ul className="divide-y divide-slate-100">
        {attachments.map((item) => (
          <li key={item.index} className="py-3 flex items-center gap-3">
            <i className={`fa-solid ${iconFor(item.mime)} text-lg`} style={{ color: '#a8071a' }} />
            <div className="min-w-0 flex-1">
              <div className="text-sm font-semibold text-slate-900 truncate">{item.name}</div>
              <div className="text-xs text-slate-500">{humanSize(item.size)} · {item.mime}</div>
            </div>
            <button
              type="button"
              onClick={() => download(item)}
              disabled={busy === item.index}
              className="btn btn-secondary px-2.5 py-1.5"
              title="Tải xuống"
            >
              <i className={busy === item.index ? 'fa-solid fa-spinner fa-spin' : 'fa-solid fa-download'} />
            </button>
          </li>
        ))}
      </ul>
    </>
  );
}
