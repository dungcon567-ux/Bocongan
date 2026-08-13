'use client';

import Link from 'next/link';
import { useRouter } from 'next/navigation';
import { useRef, useState } from 'react';
import { apiPost, ApiError } from '@/lib/api';

function humanSize(bytes) {
  if (bytes < 1024) return `${bytes} B`;
  if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(0)} KB`;
  return `${(bytes / 1024 / 1024).toFixed(1)} MB`;
}

export default function CrimeReportForm({ categories = {}, attachmentRules = {} }) {
  const router = useRouter();
  const fileInputRef = useRef(null);

  const maxFiles = attachmentRules.max_files ?? 3;
  const maxFileKb = attachmentRules.max_file_kb ?? 3072;
  const accept = attachmentRules.accept ?? ['jpg', 'jpeg', 'png', 'webp', 'pdf'];

  const [anonymous, setAnonymous] = useState(false);
  const [files, setFiles] = useState([]);
  const [sending, setSending] = useState(false);
  const [error, setError] = useState(null);

  const addFiles = (e) => {
    const picked = Array.from(e.target.files || []);
    e.target.value = '';
    if (!picked.length) return;

    setError(null);

    const tooBig = picked.find((f) => f.size > maxFileKb * 1024);
    if (tooBig) {
      setError(`Tệp "${tooBig.name}" vượt quá ${(maxFileKb / 1024).toFixed(1)}MB.`);
      return;
    }

    const merged = [...files, ...picked].slice(0, maxFiles);
    if (files.length + picked.length > maxFiles) {
      setError(`Chỉ được đính kèm tối đa ${maxFiles} tệp.`);
    }
    setFiles(merged);
  };

  const removeFile = (index) => setFiles((prev) => prev.filter((_, i) => i !== index));

  const submit = async (e) => {
    e.preventDefault();
    if (sending) return;

    const form = e.currentTarget;
    // Có tệp đính kèm nên phải gửi multipart thay vì JSON.
    const body = new FormData(form);
    body.delete('attachments');
    body.set('anonymous', anonymous ? '1' : '0');
    files.forEach((f) => body.append('attachments[]', f));

    setSending(true);
    setError(null);

    try {
      const res = await apiPost('/crime-reports', body);
      router.push(`/to-giac/da-tiep-nhan?case=${encodeURIComponent(res.case_no)}`);
    } catch (err) {
      const first =
        err instanceof ApiError && err.errors ? Object.values(err.errors)[0]?.[0] : null;
      setError(first || err.message);
      setSending(false);
    }
  };

  return (
    <>
      {error && (
        <div className="form-alert form-alert-err mt-3">
          <i className="fa-solid fa-triangle-exclamation" /> {error}
        </div>
      )}

      <form onSubmit={submit} className="cr-form mt-4">
        <label className="anon-toggle">
          <input
            type="checkbox"
            checked={anonymous}
            onChange={(e) => setAnonymous(e.target.checked)}
          />
          <div>
            <div className="anon-title">Tố giác ẩn danh</div>
            <div className="anon-sub">
              Không lưu thông tin người tố giác. Sẽ không nhận được phản hồi cá nhân.
            </div>
          </div>
        </label>

        <div className="row g-3">
          <div className="col-md-6">
            <label className="dx-label">Loại vụ việc *</label>
            <select name="category" required className="dx-select" defaultValue="">
              <option value="" disabled>— Chọn —</option>
              {Object.entries(categories).map(([k, v]) => (
                <option key={k} value={k}>{v}</option>
              ))}
            </select>
          </div>

          <div className="col-md-6">
            <label className="dx-label">Thời gian xảy ra</label>
            <input type="datetime-local" name="happened_at" className="dx-input" />
          </div>

          <div className="col-12">
            <label className="dx-label">Tiêu đề tố giác *</label>
            <input
              name="subject"
              required
              maxLength={200}
              className="dx-input"
              placeholder="Tóm tắt sự việc trong 1 dòng..."
            />
          </div>

          <div className="col-12">
            <label className="dx-label">Địa điểm xảy ra</label>
            <input
              name="location"
              maxLength={255}
              className="dx-input"
              placeholder="VD: Số 12 đường ABC, phường XYZ, quận 1, TP.HCM"
            />
          </div>

          <div className="col-12">
            <label className="dx-label">Nội dung chi tiết *</label>
            <textarea
              name="content"
              rows={7}
              required
              maxLength={5000}
              className="dx-textarea"
              style={{ resize: 'vertical' }}
              placeholder="Mô tả cụ thể: Đối tượng (đặc điểm nhận dạng), hành vi, hậu quả, chứng cứ nếu có..."
            />
            <p style={{ color: 'var(--d-text-mute)', fontSize: 12, margin: '.5rem 0 0' }}>
              Càng chi tiết càng tốt. Tối đa 5000 ký tự.
            </p>
          </div>

          {/* ---------- Tệp đính kèm ---------- */}
          <div className="col-12">
            <label className="dx-label">Tệp đính kèm (ảnh, video chụp màn hình, tài liệu)</label>

            <div className="cr-files">
              <button
                type="button"
                className="cr-file-pick"
                onClick={() => fileInputRef.current?.click()}
                disabled={files.length >= maxFiles}
              >
                <i className="fa-solid fa-paperclip" />
                {files.length >= maxFiles ? 'Đã đủ số tệp cho phép' : 'Chọn tệp…'}
              </button>

              <input
                ref={fileInputRef}
                type="file"
                multiple
                hidden
                accept={accept.map((e) => `.${e}`).join(',')}
                onChange={addFiles}
              />

              {files.length > 0 && (
                <ul className="cr-file-list">
                  {files.map((f, i) => (
                    <li key={`${f.name}-${i}`}>
                      <i className={`fa-solid ${f.type === 'application/pdf' ? 'fa-file-pdf' : 'fa-file-image'}`} />
                      <span className="cr-file-name">{f.name}</span>
                      <span className="cr-file-size">{humanSize(f.size)}</span>
                      <button type="button" onClick={() => removeFile(i)} aria-label={`Bỏ tệp ${f.name}`}>
                        <i className="fa-solid fa-xmark" />
                      </button>
                    </li>
                  ))}
                </ul>
              )}
            </div>

            <p style={{ color: 'var(--d-text-mute)', fontSize: 12, margin: '.5rem 0 0' }}>
              Tối đa {maxFiles} tệp, mỗi tệp {(maxFileKb / 1024).toFixed(1)}MB.
              Chấp nhận {accept.join(', ').toUpperCase()}.
              Tệp được lưu bảo mật, chỉ cán bộ thụ lý mới xem được.
            </p>
          </div>
        </div>

        {!anonymous && (
          <div id="reporter-fields" className="reporter-block">
            <h3><i className="fa-solid fa-user" /> Thông tin người tố giác</h3>
            <div className="row g-3">
              <div className="col-md-6">
                <label className="dx-label">Họ và tên</label>
                <input name="reporter_name" maxLength={120} className="dx-input" />
              </div>
              <div className="col-md-6">
                <label className="dx-label">Số điện thoại</label>
                <input name="reporter_phone" maxLength={30} className="dx-input" />
              </div>
              <div className="col-md-6">
                <label className="dx-label">Email</label>
                <input type="email" name="reporter_email" maxLength={160} className="dx-input" />
              </div>
              <div className="col-md-6">
                <label className="dx-label">Địa chỉ</label>
                <input name="reporter_address" maxLength={255} className="dx-input" />
              </div>
            </div>
          </div>
        )}

        <div className="cr-actions">
          <button type="submit" className="dx-btn dx-btn-primary" disabled={sending}>
            <i className={sending ? 'fa-solid fa-spinner fa-spin' : 'fa-solid fa-paper-plane'} />
            {sending ? ' Đang gửi…' : ' Gửi tin báo'}
          </button>
          <Link href="/" className="dx-btn dx-btn-ghost">Huỷ</Link>
        </div>

        <p className="cr-disclaimer">
          <i className="fa-solid fa-circle-info" /> Bằng việc gửi tin báo, bạn xác nhận thông tin cung cấp
          là đúng sự thật. Cố ý cung cấp thông tin sai sự thật có thể bị xử lý theo quy định của pháp luật.
        </p>
      </form>
    </>
  );
}
