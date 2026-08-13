'use client';

import Link from 'next/link';
import { useEffect, useState } from 'react';
import AdminShell from '@/components/admin/AdminShell';
import PostsChart from '@/components/admin/PostsChart';
import { adminGet } from '@/lib/adminApi';
import { useAuth } from '@/lib/auth';
import { formatDate, formatNumber } from '@/lib/format';

const KPI_STYLES = [
  { from: '#a8071a', to: '#7a0712', shadow: 'rgba(168,7,26,.5)' },
  { from: '#1e40af', to: '#1e3a8a', shadow: 'rgba(30,64,175,.5)' },
  { from: '#7c3aed', to: '#6d28d9', shadow: 'rgba(124,58,237,.5)' },
  { from: '#0d9488', to: '#0f766e', shadow: 'rgba(13,148,136,.5)' },
];

/** Cảnh báo việc cần xử lý — chỉ hiện khi có số liệu tương ứng. */
const ALERTS = [
  {
    key: 'reports_new',
    href: '/admin/to-giac?status=moi',
    icon: 'bullhorn',
    background: 'linear-gradient(90deg, #e11d48, #be123c)',
    title: (n) => `Bạn có ${formatNumber(n)} tin báo tố giác mới chưa xử lý`,
  },
  {
    key: 'contacts_new',
    href: '/admin/lien-he?status=moi',
    icon: 'comments',
    background: 'linear-gradient(90deg, #d97706, #b45309)',
    title: (n) => `Bạn có ${formatNumber(n)} phản ánh, kiến nghị mới chưa xử lý`,
  },
];

const QUICK_ACTIONS = [
  { href: '/admin/bai-viet/moi', icon: 'plus', label: 'Bài viết mới', color: '#a8071a' },
  { href: '/admin/chuyen-muc/moi', icon: 'folder-plus', label: 'Chuyên mục', color: '#7c3aed' },
  { href: '/admin/banner/moi', icon: 'image', label: 'Banner', color: '#2563eb' },
  { href: '/admin/lanh-dao/moi', icon: 'user-plus', label: 'Lãnh đạo', color: '#059669' },
  { href: '/admin/dich-vu-cong/moi', icon: 'bolt', label: 'Dịch vụ công', color: '#d97706' },
  { href: '/admin/cau-hinh', icon: 'gear', label: 'Cấu hình', color: '#475569' },
];

export default function AdminDashboardPage() {
  const { user } = useAuth();
  const [data, setData] = useState(null);
  const [error, setError] = useState(null);

  useEffect(() => {
    if (!user) return;
    adminGet('/admin/dashboard')
      .then(setData)
      .catch((e) => setError(e.message));
  }, [user]);

  const totals = data?.totals || {};
  const kpis = [
    { label: 'Bài viết', val: totals.posts ?? 0, sub: `${formatNumber(totals.posts_featured)} nổi bật`, icon: 'newspaper' },
    { label: 'Lượt xem', val: totals.views ?? 0, sub: 'Tổng tích lũy', icon: 'eye' },
    { label: 'Văn bản', val: totals.documents ?? 0, sub: 'Pháp luật & chỉ đạo', icon: 'scroll' },
    {
      label: 'Truy cập hôm nay',
      val: totals.visits?.today ?? 0,
      sub: `Tổng: ${formatNumber(totals.visits?.total)}`,
      icon: 'chart-line',
    },
  ];

  const topCategories = data?.top_categories || [];
  const maxCount = Math.max(...topCategories.map((c) => c.posts_count || 0), 1);

  return (
    <AdminShell breadcrumb="Quản trị" pageTitle="Tổng quan hệ thống">
      {error && (
        <div className="alert alert-error mb-5">
          <i className="fa-solid fa-triangle-exclamation mt-0.5" />
          <div>{error}</div>
        </div>
      )}

      {!data && !error && (
        <div className="card card-padded text-center" style={{ padding: '3rem' }}>
          <i className="fa-solid fa-spinner fa-spin text-2xl" style={{ color: 'var(--ax-gold)' }} />
          <p className="mt-3 text-sm text-slate-500">Đang tải số liệu…</p>
        </div>
      )}

      {data && (
        <>
          {ALERTS.filter((a) => totals[a.key] > 0).map((a) => (
            <Link
              key={a.key}
              href={a.href}
              className="block mb-4 p-4 rounded-lg text-white shadow-md hover:shadow-lg transition flex items-center justify-between"
              style={{ background: a.background }}
            >
              <div className="flex items-center gap-3">
                <i className={`fa-solid fa-${a.icon} text-2xl`} />
                <div>
                  <div className="font-bold">{a.title(totals[a.key])}</div>
                  <div className="text-xs text-white/80">Vui lòng xem xét và xử lý kịp thời</div>
                </div>
              </div>
              <i className="fa-solid fa-arrow-right" />
            </Link>
          ))}

          {/* ============= KPI ============= */}
          <div className="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            {kpis.map((k, i) => (
              <div
                className="kpi"
                key={k.label}
                style={{
                  '--kpi-from': KPI_STYLES[i].from,
                  '--kpi-to': KPI_STYLES[i].to,
                  '--kpi-shadow': KPI_STYLES[i].shadow,
                }}
              >
                <div className="flex items-start justify-between">
                  <div>
                    <div className="kpi-label">{k.label}</div>
                    <div className="kpi-num" data-counter={k.val}>0</div>
                    <div className="kpi-sub">{k.sub}</div>
                  </div>
                  <div className="kpi-icon"><i className={`fa-solid fa-${k.icon}`} /></div>
                </div>
              </div>
            ))}
          </div>

          {/* ============= BIỂU ĐỒ + TOP CHUYÊN MỤC ============= */}
          <div className="grid lg:grid-cols-3 gap-4 mb-6">
            <div className="card lg:col-span-2 card-padded">
              <div className="flex items-center justify-between mb-5">
                <div>
                  <h3 className="font-bold text-slate-900 text-base">Bài viết theo ngày</h3>
                  <p className="text-sm text-slate-500">14 ngày gần nhất</p>
                </div>
                <div className="flex items-center gap-2 text-xs">
                  <span className="badge badge-red"><i className="fa-solid fa-circle text-[6px]" /> Bài đăng</span>
                </div>
              </div>
              <PostsChart chart={data.chart || []} />
            </div>

            <div className="card card-padded">
              <div className="mb-5">
                <h3 className="font-bold text-slate-900 text-base">Top chuyên mục</h3>
                <p className="text-sm text-slate-500">Theo số lượng bài viết</p>
              </div>
              <ul className="space-y-3">
                {topCategories.map((c) => (
                  <li key={c.id}>
                    <div className="flex items-center justify-between text-sm mb-1.5">
                      <span className="flex items-center gap-2 truncate">
                        <span className="w-2 h-2 rounded-full shrink-0" style={{ background: c.color || '#a8071a' }} />
                        <span className="font-semibold text-slate-900 truncate">{c.name}</span>
                      </span>
                      <span className="text-slate-500 font-mono">{c.posts_count}</span>
                    </div>
                    <div className="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                      <div
                        className="h-full rounded-full transition-all"
                        style={{ width: `${((c.posts_count || 0) / maxCount) * 100}%`, background: c.color || '#a8071a' }}
                      />
                    </div>
                  </li>
                ))}
              </ul>
            </div>
          </div>

          {/* ============= BÀI GẦN ĐÂY + PHỔ BIẾN ============= */}
          <div className="grid lg:grid-cols-3 gap-4 mb-6">
            <div className="card lg:col-span-2 overflow-hidden">
              <div className="flex items-center justify-between p-5 border-b border-slate-100">
                <div>
                  <h3 className="font-bold text-slate-900 text-base">Bài viết gần đây</h3>
                  <p className="text-sm text-slate-500">8 bài mới nhất</p>
                </div>
                <Link href="/admin/bai-viet" className="text-sm font-semibold hover:underline" style={{ color: '#a8071a' }}>
                  Xem tất cả →
                </Link>
              </div>
              <table className="table">
                <thead>
                  <tr>
                    <th>Tiêu đề</th>
                    <th className="hidden md:table-cell">Chuyên mục</th>
                    <th className="text-center">Trạng thái</th>
                    <th className="text-right">Ngày</th>
                  </tr>
                </thead>
                <tbody>
                  {(data.recent_posts || []).map((p) => (
                    <tr key={p.id}>
                      <td>
                        <Link href={`/admin/bai-viet/${p.id}`} className="font-semibold text-slate-900 line-clamp-1">
                          {p.title}
                        </Link>
                        <div className="text-xs text-slate-500 mt-0.5">
                          <i className="fa-regular fa-eye mr-1" />{formatNumber(p.views)}
                        </div>
                      </td>
                      <td className="hidden md:table-cell">
                        <span
                          className="badge"
                          style={{
                            background: `${p.category?.color || '#a8071a'}15`,
                            color: p.category?.color || '#a8071a',
                          }}
                        >
                          {p.category?.name}
                        </span>
                      </td>
                      <td className="text-center">
                        {p.is_featured && <span className="badge badge-yellow"><i className="fa-solid fa-star text-[8px]" /> Nổi bật</span>}
                        {p.is_hot && <span className="badge badge-red"><i className="fa-solid fa-fire text-[8px]" /> Hot</span>}
                        {!p.is_featured && !p.is_hot && <span className="badge badge-gray">Bình thường</span>}
                      </td>
                      <td className="text-right text-xs text-slate-500 whitespace-nowrap">{formatDate(p.published_at)}</td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>

            <div className="card overflow-hidden">
              <div className="p-5 border-b border-slate-100">
                <h3 className="font-bold text-slate-900 text-base">
                  <i className="fa-solid fa-fire text-rose-500" /> Phổ biến nhất
                </h3>
                <p className="text-sm text-slate-500">Theo lượt xem</p>
              </div>
              <ul className="divide-y divide-slate-100">
                {(data.popular_posts || []).map((p, i) => (
                  <li className="p-4 flex gap-3 hover:bg-slate-50 transition" key={p.id}>
                    <span className="font-display text-3xl leading-none w-8 shrink-0" style={{ color: 'rgba(168,7,26,.4)' }}>
                      {String(i + 1).padStart(2, '0')}
                    </span>
                    <div className="min-w-0 flex-1">
                      <Link href={`/admin/bai-viet/${p.id}`} className="text-sm font-semibold text-slate-900 leading-snug line-clamp-2">
                        {p.title}
                      </Link>
                      <div className="text-xs text-slate-500 mt-1">
                        <i className="fa-regular fa-eye mr-1" />{formatNumber(p.views)}
                        <span className="mx-1.5 text-slate-300">·</span>
                        {p.category?.name}
                      </div>
                    </div>
                  </li>
                ))}
              </ul>
            </div>
          </div>

          {/* ============= THAO TÁC NHANH ============= */}
          <div className="card card-padded">
            <h3 className="font-bold text-slate-900 text-base mb-4">Thao tác nhanh</h3>
            <div className="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
              {QUICK_ACTIONS.map((qa) => (
                <Link
                  key={qa.href}
                  href={qa.href}
                  className="flex flex-col items-center gap-2 p-4 border border-slate-200 rounded-lg hover:bg-rose-50/50 transition group"
                >
                  <div
                    className="w-10 h-10 rounded-lg grid place-items-center transition group-hover:scale-110"
                    style={{ background: `${qa.color}15`, color: qa.color }}
                  >
                    <i className={`fa-solid fa-${qa.icon}`} />
                  </div>
                  <span className="text-xs font-semibold text-slate-700 text-center">{qa.label}</span>
                </Link>
              ))}
            </div>
          </div>
        </>
      )}
    </AdminShell>
  );
}
