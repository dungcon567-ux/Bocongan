import Link from 'next/link';
import CandEmblem from './CandEmblem';
import NewsletterForm from './NewsletterForm';
import { formatNumber } from '@/lib/format';

const SOCIALS = ['facebook-f', 'youtube', 'x-twitter'];

const PORTALS = [
  { href: 'https://bocongan.gov.vn', label: 'bocongan.gov.vn' },
  { href: 'https://mps.gov.vn', label: 'mps.gov.vn' },
  { href: 'https://en.bocongan.gov.vn', label: 'English Portal' },
  { href: 'https://dichvucong.bocongan.gov.vn', label: 'Cổng dịch vụ công' },
  { href: 'https://vneid.gov.vn', label: 'VNeID — Định danh điện tử' },
];

export default function SiteFooter({ settings = {}, visits = {} }) {
  return (
    <footer className="site-footer mt-20">
      <div className="flag-stripe" />

      <div className="max-w-[1320px] mx-auto px-4 py-16 grid md:grid-cols-12 gap-10 relative">
        <div className="md:col-span-5">
          <div className="flex items-start gap-4 mb-5">
            <CandEmblem size={90} />
            <div>
              <div className="text-[10px] uppercase tracking-widest3 text-cand-goldLight font-bold">
                CHXHCN Việt Nam
              </div>
              <div className="font-display text-3xl text-white leading-none mt-1">Bộ Công an</div>
              <p className="text-cand-goldLight text-sm font-medium mt-2 leading-snug">
                {settings.site_slogan || 'Vì An ninh Tổ quốc — Vì cuộc sống bình yên của Nhân dân'}
              </p>
            </div>
          </div>

          <div className="mt-6 space-y-2.5 text-sm text-white/75">
            <div className="flex items-start gap-3">
              <i className="fa-solid fa-location-dot text-cand-goldLight w-5 mt-1" />
              <span>{settings.address || '44 Yết Kiêu, Cửa Nam, Hà Nội'}</span>
            </div>
            <div className="flex items-start gap-3">
              <i className="fa-solid fa-phone text-cand-goldLight w-5 mt-1" />
              <span className="font-mono">{settings.hotline_main || '069.2342593'}</span>
            </div>
            <div className="flex items-start gap-3">
              <i className="fa-solid fa-envelope text-cand-goldLight w-5 mt-1" />
              <span>{settings.email || 'bandoc@mps.gov.vn'}</span>
            </div>
          </div>

          <div className="mt-7 flex gap-2">
            {SOCIALS.map((sn) => (
              <a
                key={sn}
                href="#"
                className="w-10 h-10 grid place-items-center border border-white/15 hover:bg-cand-red hover:border-cand-red transition"
                aria-label={sn}
              >
                <i className={`fa-brands fa-${sn} text-white/80`} />
              </a>
            ))}
          </div>
        </div>

        <div className="md:col-span-3">
          <h5>Liên kết</h5>
          <ul className="space-y-2.5 text-sm">
            <li><Link href="/gioi-thieu" className="text-white/75">Giới thiệu</Link></li>
            <li><Link href="/tin-tuc" className="text-white/75">Tin tức &amp; Sự kiện</Link></li>
            <li><Link href="/dich-vu-cong" className="text-white/75">Dịch vụ công trực tuyến</Link></li>
            <li><Link href="/don-vi" className="text-white/75">Đơn vị trực thuộc</Link></li>
            <li><Link href="/lien-he" className="text-white/75">Liên hệ &amp; Phản ánh</Link></li>
          </ul>
        </div>

        <div className="md:col-span-4">
          <NewsletterForm />

          <h5 className="mt-7">Cổng liên kết</h5>
          <ul className="space-y-2.5 text-sm">
            {PORTALS.map((portal) => (
              <li key={portal.href}>
                <a href={portal.href} target="_blank" rel="noopener" className="text-white/75">
                  <i className="fa-solid fa-arrow-up-right-from-square text-[10px] mr-2" />
                  {portal.label}
                </a>
              </li>
            ))}
          </ul>
        </div>
      </div>

      {/* Dải đếm lượt truy cập */}
      <div className="border-t border-white/10 bg-black/20 relative">
        <div className="max-w-[1320px] mx-auto px-4 py-3 flex flex-wrap items-center justify-center gap-x-6 gap-y-1.5 text-[11px] text-white/65 uppercase tracking-widest">
          <span>
            <i className="fa-solid fa-circle text-emerald-400 text-[6px] mr-1.5" />
            <strong className="text-white">{formatNumber(visits.online ?? 1)}</strong> đang online
          </span>
          <span className="text-white/30">·</span>
          <span>
            <i className="fa-regular fa-eye text-cand-goldLight mr-1.5" />
            Hôm nay: <strong className="text-white font-mono">{formatNumber(visits.today)}</strong>
          </span>
          <span className="text-white/30">·</span>
          <span>Tuần: <strong className="text-white font-mono">{formatNumber(visits.week)}</strong></span>
          <span className="text-white/30">·</span>
          <span>Tháng: <strong className="text-white font-mono">{formatNumber(visits.month)}</strong></span>
          <span className="text-white/30">·</span>
          <span>Tổng: <strong className="text-cand-goldLight font-mono">{formatNumber(visits.total)}</strong></span>
        </div>
      </div>

      <div className="border-t border-white/10 relative">
        <div className="max-w-[1320px] mx-auto px-4 py-5 flex flex-col md:flex-row items-center justify-between gap-3 text-xs text-white/55">
          <div>
            {settings.copyright || '© 2026 Bộ Công an nước Cộng hoà Xã hội Chủ nghĩa Việt Nam'}
          </div>
          <div className="flex items-center gap-2 tracking-widest uppercase">
            <span>Giấy phép số 50/GP-TTĐT</span>
            <span className="w-1 h-1 rounded-full bg-cand-goldLight" />
            <a href="/sitemap.xml" target="_blank" className="hover:text-cand-goldLight">Sơ đồ trang</a>
            <span className="w-1 h-1 rounded-full bg-cand-goldLight" />
            <span>Hà Nội</span>
          </div>
        </div>
      </div>
    </footer>
  );
}
