'use client';

import Link from 'next/link';
import { usePathname, useRouter, useSearchParams } from 'next/navigation';
import { Suspense, useEffect, useRef, useState } from 'react';
import CandEmblem from './CandEmblem';
import { useAuth } from '@/lib/auth';

const NAV = [
  { href: '/', label: 'TRANG CHỦ', icon: 'fa-house', mobileLabel: 'Trang chủ', exact: true },
  { href: '/gioi-thieu', label: 'GIỚI THIỆU', icon: 'fa-shield-halved', mobileLabel: 'Giới thiệu' },
  { href: '/tin-tuc', label: 'TIN TỨC', icon: 'fa-newspaper', mobileLabel: 'Tin tức', also: ['/chuyen-muc'] },
  { href: '/van-ban', label: 'VĂN BẢN', icon: 'fa-scroll', mobileLabel: 'Văn bản pháp luật' },
  { href: '/dich-vu-cong', label: 'DỊCH VỤ CÔNG', icon: 'fa-bolt', mobileLabel: 'Dịch vụ công' },
  { href: '/don-vi', label: 'ĐƠN VỊ', icon: 'fa-sitemap', mobileLabel: 'Đơn vị' },
  { href: '/to-giac', label: 'TỐ GIÁC', icon: 'fa-bullhorn', mobileLabel: 'Tố giác tội phạm', accent: true },
  { href: '/lien-he', label: 'LIÊN HỆ', icon: 'fa-headset', mobileLabel: 'Liên hệ' },
];

function isActive(pathname, item) {
  if (item.exact) return pathname === item.href;
  const prefixes = [item.href, ...(item.also || [])];
  return prefixes.some((p) => pathname === p || pathname.startsWith(`${p}/`));
}

function SearchBox({ className, inputClassName, placeholder, iconClassName, inputStyle, iconStyle }) {
  const router = useRouter();
  const searchParams = useSearchParams();
  const [q, setQ] = useState(searchParams.get('q') || '');

  useEffect(() => {
    setQ(searchParams.get('q') || '');
  }, [searchParams]);

  const submit = (e) => {
    e.preventDefault();
    const term = q.trim();
    if (!term) return;
    router.push(`/tim-kiem?q=${encodeURIComponent(term)}`);
  };

  return (
    <form onSubmit={submit} className={className}>
      <input
        name="q"
        value={q}
        onChange={(e) => setQ(e.target.value)}
        placeholder={placeholder}
        className={inputClassName}
        style={inputStyle}
        aria-label="Tìm kiếm"
      />
      <i className={iconClassName} style={iconStyle} />
    </form>
  );
}

function UserArea() {
  const { user, ready, logout } = useAuth();
  const [open, setOpen] = useState(false);
  const wrapRef = useRef(null);

  useEffect(() => {
    if (!open) return;
    const onDocClick = (e) => {
      if (!wrapRef.current?.contains(e.target)) setOpen(false);
    };
    document.addEventListener('click', onDocClick);
    return () => document.removeEventListener('click', onDocClick);
  }, [open]);

  if (!ready || !user) {
    return (
      <Link href="/admin/dang-nhap" className="btn-secondary">
        <i className="fa-solid fa-right-to-bracket" /> Đăng nhập
      </Link>
    );
  }

  return (
    <div className="relative" ref={wrapRef}>
      <button
        type="button"
        onClick={(e) => {
          e.stopPropagation();
          setOpen((v) => !v);
        }}
        className="flex items-center gap-2.5 pl-2 pr-3 py-1.5 rounded-sm border border-cand-line hover:border-cand-red bg-white transition"
      >
        <div className="w-8 h-8 rounded-full bg-gradient-to-br from-cand-red to-cand-redDark grid place-items-center text-white font-bold text-xs">
          {user.name?.charAt(0).toUpperCase()}
        </div>
        <div className="leading-tight text-left">
          <div className="text-xs font-bold text-cand-ink line-clamp-1">{user.name}</div>
          <div className="text-[10px] text-cand-inkSoft uppercase tracking-wider">
            {user.is_admin ? 'Quản trị viên' : 'Người dùng'}
          </div>
        </div>
        <i className="fa-solid fa-chevron-down text-[10px] text-cand-inkSoft" />
      </button>

      {open && (
        <div className="absolute right-0 top-full mt-2 w-60 bg-white border border-cand-line shadow-lg rounded-sm overflow-hidden z-50">
          <div className="px-4 py-3 bg-cand-cream border-b border-cand-line">
            <div className="text-sm font-bold text-cand-ink">{user.name}</div>
            <div className="text-xs text-cand-inkSoft mt-0.5">{user.email}</div>
          </div>

          {user.is_admin && (
            <>
              <Link href="/admin" className="flex items-center gap-2.5 px-4 py-2.5 text-sm hover:bg-cand-cream transition">
                <i className="fa-solid fa-gauge-high w-4 text-cand-red" />
                <span className="text-cand-ink font-medium">Bảng quản trị</span>
              </Link>
              <Link href="/admin/bai-viet" className="flex items-center gap-2.5 px-4 py-2.5 text-sm hover:bg-cand-cream transition">
                <i className="fa-solid fa-newspaper w-4 text-cand-red" />
                <span className="text-cand-ink font-medium">Quản lý bài viết</span>
              </Link>
              <div className="border-t border-cand-line" />
            </>
          )}

          <button
            type="button"
            onClick={() => logout()}
            className="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm hover:bg-rose-50 transition text-left"
          >
            <i className="fa-solid fa-arrow-right-from-bracket w-4 text-rose-600" />
            <span className="text-rose-700 font-medium">Đăng xuất</span>
          </button>
        </div>
      )}
    </div>
  );
}

export default function SiteHeader({ settings = {}, todayLabel = '' }) {
  const pathname = usePathname();

  return (
    <>
      {/* ============= DẢI KHẨN CẤP ============= */}
      <div className="emergency-band">
        <div className="max-w-[1320px] mx-auto px-4 py-2 flex flex-wrap items-center justify-between gap-2 relative">
          <div className="flex items-center gap-1 flex-wrap">
            <span className="font-semibold tracking-wider">
              <i className="fa-solid fa-calendar-day mr-1.5" />
              {todayLabel}
            </span>
            <span className="star-divider" />
            <span className="hidden md:inline">
              <i className="fa-solid fa-location-dot mr-1.5" />
              {settings.address || '44 Yết Kiêu, Cửa Nam, Hà Nội'}
            </span>
          </div>
          <div className="flex items-center gap-1 flex-wrap">
            <a href="tel:113" className="font-semibold tracking-wider">
              <i className="fa-solid fa-phone-volume mr-1.5" />
              Khẩn cấp <strong>113</strong>
            </a>
            <span className="star-divider" />
            <a href="tel:114" className="hidden sm:inline">
              PCCC <strong>114</strong>
            </a>
            <span className="hidden sm:inline star-divider" />
            <a href={`mailto:${settings.email || 'bandoc@mps.gov.vn'}`} className="hidden md:inline">
              <i className="fa-solid fa-envelope mr-1.5" />
              {settings.email || 'bandoc@mps.gov.vn'}
            </a>
          </div>
        </div>
      </div>

      {/* ============= HEADER ============= */}
      <header id="site-header" className="site-header sticky top-0 z-50">
        <div className="max-w-[1320px] mx-auto px-4">
          <div className="flex items-center justify-between gap-6 py-4">
            <Link href="/" className="flex items-center gap-3 group shrink-0">
              <div className="shrink-0 transition-transform duration-500 group-hover:-rotate-12 group-hover:scale-105">
                <CandEmblem size={54} animate showText={false} />
              </div>
              <div className="leading-tight">
                <div className="text-[10px] uppercase tracking-widest3 font-bold text-cand-red">
                  Cộng hoà Xã hội Chủ nghĩa Việt Nam
                </div>
                <div className="font-display text-[26px] text-cand-navy leading-none mt-0.5">Bộ Công an</div>
                <div className="text-[10.5px] text-cand-inkSoft mt-0.5 italic">Cổng thông tin điện tử chính thức</div>
              </div>
            </Link>

            <div className="hidden lg:flex items-center gap-3">
              <Suspense fallback={null}>
                <SearchBox
                  className="relative"
                  placeholder="Tìm kiếm tin tức, văn bản…"
                  inputClassName="pl-10 pr-4 py-2.5 bg-white border border-cand-line rounded-sm text-sm w-64 focus:outline-none focus:border-cand-red transition"
                  iconClassName="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-cand-inkSoft text-sm"
                />
              </Suspense>

              <a
                href="https://dichvucong.bocongan.gov.vn"
                target="_blank"
                rel="noopener"
                className="btn-primary"
              >
                <i className="fa-solid fa-arrow-up-right-from-square" /> DV công
              </a>

              <UserArea />
            </div>

            <button
              id="menuBtn"
              className="lg:hidden text-cand-navy text-2xl"
              type="button"
              data-bs-toggle="offcanvas"
              data-bs-target="#mobileOffcanvas"
              aria-controls="mobileOffcanvas"
              aria-label="Mở menu"
            >
              <i className="fa-solid fa-bars" />
            </button>
          </div>
        </div>

        <nav className="border-t border-cand-line bg-white/60">
          <div className="max-w-[1320px] mx-auto px-4">
            <ul className="hidden lg:flex items-center gap-7">
              {NAV.map((item) => (
                <li key={item.href}>
                  <Link
                    href={item.href}
                    className={`nav-link${item.accent ? ' text-cand-red' : ''}${isActive(pathname, item) ? ' active' : ''}`}
                  >
                    {item.accent && <i className="fa-solid fa-bullhorn text-xs mr-1" />}
                    {item.label}
                  </Link>
                </li>
              ))}
            </ul>
          </div>
        </nav>
      </header>

      {/* ============= MENU DI ĐỘNG (Bootstrap offcanvas) ============= */}
      <div
        className="offcanvas offcanvas-end"
        tabIndex={-1}
        id="mobileOffcanvas"
        aria-labelledby="mobileOffcanvasLabel"
        style={{ width: 320, maxWidth: '90vw' }}
      >
        <div className="offcanvas-header">
          <h5 className="offcanvas-title d-flex align-items-center gap-2" id="mobileOffcanvasLabel">
            <span style={{ filter: 'drop-shadow(0 0 6px rgba(254,212,42,.5))', lineHeight: 0 }}>
              <CandEmblem size={32} showText={false} />
            </span>
            <span>BỘ CÔNG AN</span>
          </h5>
          <button type="button" className="btn-close" data-bs-dismiss="offcanvas" aria-label="Đóng" />
        </div>

        <div className="offcanvas-body p-0">
          <div className="px-3 pt-3 pb-2">
            <Suspense fallback={null}>
              <SearchBox
                className="position-relative"
                placeholder="Tìm kiếm…"
                inputClassName="form-control text-white"
                inputStyle={{
                  paddingLeft: 36,
                  background: 'rgba(255,255,255,.08)',
                  borderColor: 'rgba(255,255,255,.15)',
                  color: '#fff',
                }}
                iconClassName="fa-solid fa-magnifying-glass position-absolute"
                iconStyle={{
                  left: 12,
                  top: '50%',
                  transform: 'translateY(-50%)',
                  color: 'rgba(255,255,255,.5)',
                  fontSize: 13,
                }}
              />
            </Suspense>
          </div>

          <nav className="px-2 pb-3">
            {NAV.map((item) => (
              <Link
                key={item.href}
                href={item.href}
                data-bs-dismiss="offcanvas"
                className={`nav-link${isActive(pathname, item) ? ' active' : ''}`}
                style={item.accent ? { color: '#fde047', borderLeftColor: '#fde047' } : undefined}
              >
                <i className={`fa-solid ${item.icon} me-2`} />
                {item.mobileLabel}
              </Link>
            ))}
          </nav>

          <div className="px-3 py-3 border-top" style={{ borderColor: 'rgba(255,255,255,.1)' }}>
            <Link
              className="d-block py-2 text-decoration-none"
              style={{ color: '#fde047', fontWeight: 700 }}
              href="/admin"
              data-bs-dismiss="offcanvas"
            >
              <i className="fa-solid fa-gauge-high me-2" />
              Khu quản trị
            </Link>
          </div>
        </div>
      </div>
    </>
  );
}
