'use client';

import { createContext, useCallback, useContext, useEffect, useMemo, useState } from 'react';
import { apiGet, apiPost } from './api';

const TOKEN_KEY = 'bca_admin_token';

export function getToken() {
  if (typeof window === 'undefined') return null;
  return window.localStorage.getItem(TOKEN_KEY);
}

const AuthContext = createContext(null);

export function AuthProvider({ children }) {
  const [token, setToken] = useState(null);
  const [user, setUser] = useState(null);
  // `ready` = đã kiểm tra xong token lưu sẵn; tránh chớp giao diện "chưa đăng nhập".
  const [ready, setReady] = useState(false);

  useEffect(() => {
    const stored = getToken();

    if (!stored) {
      setReady(true);
      return;
    }

    let cancelled = false;

    apiGet('/auth/me', {}, { token: stored })
      .then((res) => {
        if (cancelled) return;
        setToken(stored);
        setUser(res.user);
      })
      .catch(() => {
        if (cancelled) return;
        window.localStorage.removeItem(TOKEN_KEY);
      })
      .finally(() => {
        if (!cancelled) setReady(true);
      });

    return () => {
      cancelled = true;
    };
  }, []);

  const login = useCallback(async (email, password) => {
    const res = await apiPost('/auth/login', { email, password });
    window.localStorage.setItem(TOKEN_KEY, res.token);
    setToken(res.token);
    setUser(res.user);
    return res.user;
  }, []);

  const logout = useCallback(async () => {
    const current = getToken();
    if (current) {
      // Thu hồi token phía máy chủ; kể cả thất bại vẫn xoá phía trình duyệt.
      await apiPost('/auth/logout', {}, { token: current }).catch(() => {});
    }
    window.localStorage.removeItem(TOKEN_KEY);
    setToken(null);
    setUser(null);
  }, []);

  const value = useMemo(
    () => ({ token, user, ready, login, logout }),
    [token, user, ready, login, logout]
  );

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}

export function useAuth() {
  const ctx = useContext(AuthContext);
  if (!ctx) throw new Error('useAuth phải được dùng bên trong <AuthProvider>.');
  return ctx;
}
