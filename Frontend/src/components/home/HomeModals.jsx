'use client';

import { useRouter } from 'next/navigation';
import { useRef, useState } from 'react';
import { apiPost, ApiError } from '@/lib/api';

function hideModal(el) {
  const bs = typeof window !== 'undefined' ? window.bootstrap : null;
  if (bs && el) bs.Modal.getInstance(el)?.hide();
}

function CrimeReportModal({ categories }) {
  const router = useRouter();
  const modalRef = useRef(null);
  const [sending, setSending] = useState(false);
  const [errors, setErrors] = useState({});
  const [message, setMessage] = useState(null);

  const submit = async (e) => {
    e.preventDefault();
    if (sending) return;

    const form = e.currentTarget;
    const data = Object.fromEntries(new FormData(form).entries());

    setSending(true);
    setErrors({});
    setMessage(null);

    try {
      const res = await apiPost('/crime-reports', data);
      form.reset();
      hideModal(modalRef.current);
      router.push(`/to-giac/da-tiep-nhan?case=${encodeURIComponent(res.case_no)}`);
    } catch (error) {
      if (error instanceof ApiError && error.status === 422) setErrors(error.errors);
      setMessage(error.message);
    } finally {
      setSending(false);
    }
  };

  return (
    <div className="modal fade" id="crimeReportModal" tabIndex={-1} aria-hidden="true" ref={modalRef}>
      <div className="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div className="modal-content">
          <div className="modal-header">
            <h5 className="modal-title d-flex align-items-center gap-2">
              <i className="fa-solid fa-bullhorn" /> Tố giác tội phạm
            </h5>
            <button type="button" className="btn-close" data-bs-dismiss="modal" aria-label="Đóng" />
          </div>

          <form onSubmit={submit}>
            <div className="modal-body p-4">
              <div className="alert alert-warning border-0 mb-4" style={{ background: '#fef3c7', color: '#7c2d12' }}>
                <i className="fa-solid fa-shield-halved me-2" />
                <strong>Cam kết bảo mật:</strong> Thông tin được bảo vệ. Có thể tố giác ẩn danh.
              </div>

              {message && (
                <div className="alert alert-danger border-0 mb-4">
                  <i className="fa-solid fa-circle-exclamation me-2" />
                  {message}
                </div>
              )}

              <div className="row g-3">
                <div className="col-md-6">
                  <label className="form-label fw-bold text-uppercase small">Họ và tên</label>
                  <input type="text" name="reporter_name" maxLength={120} className="form-control form-control-lg" />
                </div>
                <div className="col-md-6">
                  <label className="form-label fw-bold text-uppercase small">Số điện thoại</label>
                  <input type="tel" name="reporter_phone" maxLength={30} className="form-control form-control-lg" />
                </div>

                <div className="col-12">
                  <label className="form-label fw-bold text-uppercase small">Loại tố giác *</label>
                  <select name="category" required className="form-select form-select-lg">
                    <option value="">— Chọn —</option>
                    {Object.entries(categories).map(([value, label]) => (
                      <option key={value} value={value}>{label}</option>
                    ))}
                  </select>
                  {errors.category && <div className="text-danger small mt-1">{errors.category[0]}</div>}
                </div>

                <div className="col-12">
                  <label className="form-label fw-bold text-uppercase small">Tiêu đề *</label>
                  <input type="text" name="subject" required maxLength={200} className="form-control form-control-lg" />
                  {errors.subject && <div className="text-danger small mt-1">{errors.subject[0]}</div>}
                </div>

                <div className="col-12">
                  <label className="form-label fw-bold text-uppercase small">Địa điểm</label>
                  <input type="text" name="location" maxLength={255} className="form-control form-control-lg" />
                </div>

                <div className="col-12">
                  <label className="form-label fw-bold text-uppercase small">Mô tả *</label>
                  <textarea name="content" required rows={4} maxLength={5000} className="form-control" />
                  {errors.content && <div className="text-danger small mt-1">{errors.content[0]}</div>}
                </div>
              </div>
            </div>

            <div className="modal-footer" style={{ background: '#f8fafc' }}>
              <button type="button" className="btn btn-secondary bs-btn" data-bs-dismiss="modal">Huỷ</button>
              <button type="submit" className="btn btn-primary bs-btn" disabled={sending}>
                <i className={`me-2 ${sending ? 'fa-solid fa-spinner fa-spin' : 'fa-solid fa-paper-plane'}`} />
                Gửi
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  );
}

function NewsletterModal() {
  const [state, setState] = useState({ sending: false, message: null, tone: 'info' });

  const submit = async (e) => {
    e.preventDefault();
    const form = e.currentTarget;
    const email = new FormData(form).get('email');

    setState({ sending: true, message: null, tone: 'info' });

    try {
      const res = await apiPost('/newsletter', { email });
      setState({
        sending: false,
        message: res.message,
        tone: res.status === 'already' ? 'warning' : 'success',
      });
      if (res.status !== 'already') form.reset();
    } catch (error) {
      const detail = error instanceof ApiError ? error.errors?.email?.[0] || error.message : error.message;
      setState({ sending: false, message: detail, tone: 'danger' });
    }
  };

  return (
    <div className="modal fade" id="newsletterModal" tabIndex={-1} aria-hidden="true">
      <div className="modal-dialog modal-dialog-centered">
        <div className="modal-content">
          <div className="modal-header">
            <h5 className="modal-title d-flex align-items-center gap-2">
              <i className="fa-solid fa-envelope-open-text" /> Đăng ký nhận tin
            </h5>
            <button type="button" className="btn-close" data-bs-dismiss="modal" aria-label="Đóng" />
          </div>

          <div className="modal-body p-4 text-center">
            <i className="fa-solid fa-paper-plane" style={{ fontSize: 48, color: '#a8071a', marginBottom: '1rem' }} />
            <p style={{ color: '#64748b' }}>Nhận tin tức, cảnh báo và văn bản mới qua email.</p>

            {state.message && (
              <div className={`alert alert-${state.tone} border-0 py-2 small`}>{state.message}</div>
            )}

            <form onSubmit={submit}>
              <div className="input-group input-group-lg">
                <input type="email" name="email" required maxLength={160} className="form-control" placeholder="email@example.com" />
                <button className="btn btn-primary bs-btn" type="submit" disabled={state.sending}>
                  {state.sending ? 'Đang gửi…' : 'Đăng ký'}
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  );
}

export default function HomeModals({ crimeCategories = {} }) {
  return (
    <>
      <CrimeReportModal categories={crimeCategories} />
      <NewsletterModal />
    </>
  );
}
