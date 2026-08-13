'use client';

import Link from 'next/link';
import { useRouter, useSearchParams } from 'next/navigation';
import { Suspense, useEffect, useState } from 'react';
import { useAuth } from '@/lib/auth';
import { ApiError } from '@/lib/api';

function LoginForm() {
  const router = useRouter();
  const searchParams = useSearchParams();
  const { login, user, ready } = useAuth();

  const [email, setEmail] = useState('admin@bocongan.gov.vn');
  const [password, setPassword] = useState('');
  const [error, setError] = useState(null);
  const [sending, setSending] = useState(false);

  const next = searchParams.get('next') || '/admin';

  // Đã đăng nhập rồi thì vào thẳng khu quản trị.
  useEffect(() => {
    if (ready && user) router.replace(next);
  }, [ready, user, router, next]);

  const submit = async (e) => {
    e.preventDefault();
    if (sending) return;

    setSending(true);
    setError(null);

    try {
      await login(email, password);
      router.replace(next);
    } catch (err) {
      const detail =
        err instanceof ApiError && err.errors
          ? Object.values(err.errors)[0]?.[0]
          : null;
      setError(detail || err.message);
      setSending(false);
    }
  };

  return (
    <div className="w-full max-w-md">
      <div className="text-center mb-6">
        <div className="inline-flex items-center justify-center mb-5">
          {/* eslint-disable-next-line @next/next/no-img-element */}
          <img src="/images/emblem/cand-emblem.svg" alt="" className="w-20 h-20 drop-shadow-2xl" />
        </div>
        <h1 className="font-display text-3xl text-white">Cổng Quản trị</h1>
        <p className="text-white/80 text-sm mt-1">Bộ Công an Việt Nam</p>
      </div>

      <div className="bg-white shadow-2xl rounded-md overflow-hidden">
        <div className="h-1" style={{ background: 'linear-gradient(90deg,#a8071a,#d4a017,#a8071a)' }} />
        <div className="p-8">
          <h2 className="text-xl font-bold text-slate-900">Đăng nhập</h2>
          <p className="text-sm text-slate-500 mt-1">Vui lòng đăng nhập để tiếp tục</p>

          {error && (
            <div className="mt-4 p-3 rounded-md bg-rose-50 border-l-4 border-rose-500 text-rose-800 text-sm">
              <i className="fa-solid fa-triangle-exclamation mr-2" />
              {error}
            </div>
          )}

          <form onSubmit={submit} className="mt-6 space-y-4">
            <div>
              <label className="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Email</label>
              <div className="relative">
                <i className="fa-solid fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" />
                <input
                  type="email"
                  name="email"
                  value={email}
                  onChange={(e) => setEmail(e.target.value)}
                  required
                  autoFocus
                  className="w-full pl-10 pr-3 py-3 border border-slate-300 rounded-md focus:outline-none text-sm text-slate-900"
                  style={{ '--tw-ring-color': 'rgba(168,7,26,.1)' }}
                />
              </div>
            </div>

            <div>
              <label className="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Mật khẩu</label>
              <div className="relative">
                <i className="fa-solid fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" />
                <input
                  type="password"
                  name="password"
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                  required
                  className="w-full pl-10 pr-3 py-3 border border-slate-300 rounded-md focus:outline-none text-sm text-slate-900"
                />
              </div>
            </div>

            <button
              type="submit"
              disabled={sending}
              className="w-full py-3 text-white font-semibold rounded-md transition shadow-md hover:shadow-lg disabled:opacity-70"
              style={{ background: '#a8071a' }}
            >
              <i className={`mr-2 ${sending ? 'fa-solid fa-spinner fa-spin' : 'fa-solid fa-arrow-right-to-bracket'}`} />
              {sending ? 'Đang đăng nhập…' : 'Đăng nhập'}
            </button>
          </form>
        </div>
      </div>

      <div className="text-center mt-6 text-white/70 text-xs">
        <Link href="/" className="hover:text-white">
          <i className="fa-solid fa-arrow-left mr-1" />Quay về trang chủ
        </Link>
        <span className="mx-3">·</span>
        © 2026 Bộ Công an Việt Nam
      </div>
    </div>
  );
}

export default function AdminLoginPage() {
  return (
    <div className="min-h-screen login-bg flex items-center justify-center p-4">
      <Suspense fallback={null}>
        <LoginForm />
      </Suspense>
    </div>
  );
}
