'use client';

import Link from 'next/link';
import { usePathname, useRouter } from 'next/navigation';
import { useEffect, useState } from 'react';
import { useAuth } from '@/lib/auth';
import { adminGet } from '@/lib/adminApi';
import { formatNumber } from '@/lib/format';

const NAV = [
  { type: 'link', href: '/admin', icon: 'fa-gauge-high', label: 'Tổng quan', exact: true },

  { type: 'section', label: 'Nội dung' },
  { type: 'link', href: '/admin/bai-viet', icon: 'fa-newspaper', label: 'Bài viết', count: 'posts' },
  { type: 'link', href: '/admin/chuyen-muc', icon: 'fa-layer-group', label: 'Chuyên mục', count: 'categories' },
  { type: 'link', href: '/admin/banner', icon: 'fa-images', label: 'Banner', count: 'banners' },

  { type: 'section', label: 'Tổ chức' },
  { type: 'link', href: '/admin/lanh-dao', icon: 'fa-user-tie', label: 'Lãnh đạo', count: 'leaders' },
  { type: 'link', href: '/admin/don-vi', icon: 'fa-sitemap', label: 'Đơn vị', count: 'departments' },

  { type: 'section', label: 'Dịch vụ' },
  { type: 'link', href: '/admin/dich-vu-cong', icon: 'fa-bolt', label: 'Dịch vụ công', count: 'services' },
  { type: 'link', href: '/admin/duong-day-nong', icon: 'fa-phone-volume', label: 'Đường dây nóng', count: 'hotlines' },
  { type: 'link', href: '/admin/van-ban', icon: 'fa-scroll', label: 'Văn bản', count: 'documents' },

  { type: 'section', label: 'Tương tác công dân' },
  { type: 'link', href: '/admin/to-giac', icon: 'fa-bullhorn', label: 'Tố giác tội phạm', count: 'crime_reports', alertCount: 'crime_new' },
  { type: 'link', href: '/admin/lien-he', icon: 'fa-comments', label: 'Phản ánh, kiến nghị', count: 'contacts', alertCount: 'contacts_new' },
  { type: 'link', href: '/admin/dang-ky-nhan-tin', icon: 'fa-envelope-open-text', label: 'Đăng ký nhận tin', count: 'subscribers' },

  { type: 'section', label: 'Hệ thống' },
  { type: 'link', href: '/admin/cau-hinh', icon: 'fa-gear', label: 'Cấu hình' },
];

function isActive(pathname, item) {
  if (item.exact) return pathname === item.href;
  return pathname === item.href || pathname.startsWith(`${item.href}/`);
}

export default function AdminShell({ breadcrumb = 'Quản trị', pageTitle = 'Tổng quan', children }) {
  const pathname = usePathname();
  const router = useRouter();
  const { user, ready, logout } = useAuth();
  const [sidebarOpen, setSidebarOpen] = useState(false);
  const [counts, setCounts] = useState({});

  // Chưa đăng nhập → về trang đăng nhập, kèm đường dẫn để quay lại sau.
  useEffect(() => {
    if (ready && !user) {
      router.replace(`/admin/dang-nhap?next=${encodeURIComponent(pathname)}`);
    }
  }, [ready, user, router, pathname]);

  useEffect(() => {
    if (!user) return;
    adminGet('/admin/counts')
      .then((res) => setCounts(res.data || {}))
      .catch(() => {});
  }, [user, pathname]);

  // Đổi trang thì đóng menu di động.
  useEffect(() => {
    setSidebarOpen(false);
  }, [pathname]);

  if (!ready || !user) {
    return (
      <div className="min-h-screen grid place-items-center" style={{ color: 'var(--ax-gold)' }}>
        <div className="text-center">
          <i className="fa-solid fa-spinner fa-spin text-3xl" />
          <p className="mt-3 text-sm">Đang kiểm tra phiên đăng nhập…</p>
        </div>
      </div>
    );
  }

  return (
    <>
      <div id="axBg" />
      <div className="ax-orb" />
      <div className="ax-grain" />

      <div className="min-h-screen flex">
        <aside id="sidebar" className={`sidebar w-64 lg:w-64 flex-shrink-0 flex flex-col${sidebarOpen ? ' open' : ''}`}>
          <div className="sidebar-brand">
            {/* eslint-disable-next-line @next/next/no-img-element */}
            <img src="/images/emblem/cand-emblem.svg" alt="" />
            <div>
              <div className="name">Bộ Công an</div>
              <div className="sub">Quản trị</div>
            </div>
          </div>

          <nav className="flex-1 overflow-y-auto py-3">
            {NAV.map((item, i) =>
              item.type === 'section' ? (
                <div className="sidebar-section" key={`s-${i}`}>{item.label}</div>
              ) : (
                <Link
                  key={item.href}
                  href={item.href}
                  className={`sidebar-link${isActive(pathname, item) ? ' active' : ''}`}
                >
                  <i className={`fa-solid ${item.icon}`} /> {item.label}
                  {item.alertCount && counts[item.alertCount] > 0 ? (
                    <span
                      className="badge"
                      style={{
                        background: 'linear-gradient(180deg, #dc2626, #991b1b)',
                        color: '#fff',
                        borderColor: '#fca5a5',
                        animation: 'pulse 1.5s ease-in-out infinite',
                      }}
                    >
                      {counts[item.alertCount]} mới
                    </span>
                  ) : (
                    item.count && <span className="badge">{formatNumber(counts[item.count] ?? 0)}</span>
                  )}
                </Link>
              )
            )}

            <a href="/" target="_blank" rel="noopener" className="sidebar-link">
              <i className="fa-solid fa-arrow-up-right-from-square" /> Xem website
            </a>
          </nav>

          <div className="p-3 border-t" style={{ borderColor: 'var(--ax-line)' }}>
            <button
              type="button"
              onClick={async () => {
                await logout();
                router.replace('/admin/dang-nhap');
              }}
              className="w-full sidebar-link rounded-md"
              style={{ color: '#fca5a5' }}
            >
              <i className="fa-solid fa-arrow-right-from-bracket" /> Đăng xuất
            </button>
          </div>
        </aside>

        <div
          className="sidebar-overlay"
          onClick={() => setSidebarOpen(false)}
          style={sidebarOpen ? { opacity: 1, visibility: 'visible' } : undefined}
        />

        <div className="flex-1 flex flex-col min-w-0">
          <header className="topbar sticky top-0 z-40 px-3 lg:px-6 py-3 flex items-center justify-between gap-3">
            <div className="flex items-center gap-2 md:gap-3 min-w-0 flex-1">
              <button
                type="button"
                onClick={() => setSidebarOpen((v) => !v)}
                className="lg:hidden text-2xl shrink-0 p-1"
                style={{ color: 'var(--ax-gold)' }}
                aria-label="Mở menu"
              >
                <i className="fa-solid fa-bars" />
              </button>
              <div className="min-w-0">
                <div className="breadcrumb-label truncate">{breadcrumb}</div>
                <h1 className="page-title truncate">{pageTitle}</h1>
              </div>
            </div>

            <div className="flex items-center gap-3">
              <a href="/" target="_blank" rel="noopener" className="hidden md:inline-flex btn btn-ghost text-xs">
                <i className="fa-solid fa-globe" /> Xem website
              </a>
              <div className="hidden md:block w-px h-7" style={{ background: 'var(--ax-line)' }} />
              <div className="flex items-center gap-2.5">
                <div className="user-avatar">{user.name?.charAt(0).toUpperCase()}</div>
                <div className="hidden md:block leading-tight">
                  <div className="text-sm font-semibold" style={{ color: '#fff' }}>{user.name}</div>
                  <div className="text-[11px]" style={{ color: 'var(--ax-text-mute)' }}>{user.email}</div>
                </div>
              </div>
            </div>
          </header>

          <main className="flex-1 p-4 lg:p-6">{children}</main>
        </div>
      </div>
    </>
  );
}
