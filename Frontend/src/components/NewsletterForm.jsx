'use client';

import { useState } from 'react';
import { apiPost, ApiError } from '@/lib/api';

export default function NewsletterForm() {
  const [email, setEmail] = useState('');
  const [feedback, setFeedback] = useState(null); // { type: 'success'|'info'|'error', message }
  const [sending, setSending] = useState(false);

  const submit = async (e) => {
    e.preventDefault();
    if (sending) return;

    setSending(true);
    setFeedback(null);

    try {
      const res = await apiPost('/newsletter', { email });
      setFeedback({
        type: res.status === 'already' ? 'info' : 'success',
        message: res.message,
      });
      if (res.status !== 'already') setEmail('');
    } catch (error) {
      const message =
        error instanceof ApiError
          ? error.errors?.email?.[0] || error.message
          : 'Không gửi được đăng ký. Vui lòng thử lại.';
      setFeedback({ type: 'error', message });
    } finally {
      setSending(false);
    }
  };

  return (
    <>
      {feedback?.type === 'success' && (
        <div className="mb-3 p-3 bg-emerald-500/15 border-l-4 border-emerald-400 text-emerald-200 text-xs">
          <i className="fa-solid fa-circle-check mr-1" />
          {feedback.message}
        </div>
      )}
      {feedback?.type === 'info' && (
        <div className="mb-3 p-3 bg-amber-500/15 border-l-4 border-amber-400 text-amber-200 text-xs">
          <i className="fa-solid fa-circle-info mr-1" />
          {feedback.message}
        </div>
      )}
      {feedback?.type === 'error' && (
        <div className="mb-3 p-3 bg-rose-500/15 border-l-4 border-rose-400 text-rose-200 text-xs">
          <i className="fa-solid fa-circle-exclamation mr-1" />
          {feedback.message}
        </div>
      )}

      <h5>Đăng ký nhận tin</h5>
      <p className="text-white/65 text-sm mb-4">Cập nhật tin tức chính thống từ Bộ Công an.</p>

      <form onSubmit={submit} className="flex gap-2">
        <input
          type="email"
          name="email"
          required
          maxLength={160}
          value={email}
          onChange={(e) => setEmail(e.target.value)}
          placeholder="email@example.com"
          className="flex-1 px-3 py-2.5 bg-white/10 border border-white/20 text-white placeholder-white/40 rounded text-sm focus:outline-none focus:border-cand-goldLight"
        />
        <button
          type="submit"
          disabled={sending}
          className="px-4 py-2.5 bg-cand-red hover:bg-cand-redDark text-white rounded text-sm font-bold transition disabled:opacity-60"
          aria-label="Đăng ký nhận tin"
        >
          <i className={sending ? 'fa-solid fa-spinner fa-spin' : 'fa-solid fa-paper-plane'} />
        </button>
      </form>
    </>
  );
}
