'use client';

import { useState } from 'react';
import { apiPost, ApiError } from '@/lib/api';

export default function ContactForm() {
  const [sending, setSending] = useState(false);
  const [ok, setOk] = useState(null);
  const [error, setError] = useState(null);

  const submit = async (e) => {
    e.preventDefault();
    if (sending) return;

    const form = e.currentTarget;
    const data = Object.fromEntries(new FormData(form).entries());

    setSending(true);
    setOk(null);
    setError(null);

    try {
      const res = await apiPost('/contact', data);
      setOk(res.message);
      form.reset();
    } catch (err) {
      const first =
        err instanceof ApiError && err.errors
          ? Object.values(err.errors)[0]?.[0]
          : null;
      setError(first || err.message);
    } finally {
      setSending(false);
    }
  };

  return (
    <>
      {ok && (
        <div className="form-alert form-alert-ok">
          <i className="fa-solid fa-circle-check" /> {ok}
        </div>
      )}
      {error && (
        <div className="form-alert form-alert-err">
          <i className="fa-solid fa-triangle-exclamation" /> {error}
        </div>
      )}

      <form onSubmit={submit} className="contact-form">
        <div className="row g-3">
          <div className="col-md-6">
            <label className="dx-label">Họ và tên *</label>
            <input name="name" required maxLength={120} className="dx-input" />
          </div>
          <div className="col-md-6">
            <label className="dx-label">Email *</label>
            <input type="email" name="email" required maxLength={160} className="dx-input" />
          </div>
          <div className="col-md-6">
            <label className="dx-label">Số điện thoại</label>
            <input name="phone" maxLength={30} className="dx-input" />
          </div>
          <div className="col-md-6">
            <label className="dx-label">Chủ đề *</label>
            <input name="subject" required maxLength={200} className="dx-input" />
          </div>
          <div className="col-12">
            <label className="dx-label">Nội dung *</label>
            <textarea
              name="message"
              required
              maxLength={5000}
              rows={6}
              className="dx-textarea"
              style={{ resize: 'vertical' }}
            />
          </div>
          <div className="col-12">
            <button type="submit" className="dx-btn dx-btn-primary" disabled={sending}>
              <i className={sending ? 'fa-solid fa-spinner fa-spin' : 'fa-solid fa-paper-plane'} />
              {sending ? ' Đang gửi…' : ' Gửi phản ánh'}
            </button>
          </div>
        </div>
      </form>
    </>
  );
}
