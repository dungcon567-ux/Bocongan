import '@/styles/globals.css';
import SiteHeader from '@/components/SiteHeader';
import SiteFooter from '@/components/SiteFooter';
import ClientEffects from '@/components/ClientEffects';
import ServiceWorkerRegister from '@/components/ServiceWorkerRegister';
import { getBootstrap } from '@/lib/site';
import { vnTodayLabel } from '@/lib/format';

const ORGANIZATION_LD = {
  '@context': 'https://schema.org',
  '@type': 'GovernmentOrganization',
  name: 'Bộ Công an Việt Nam',
  alternateName: 'Ministry of Public Security of Vietnam',
  description:
    'Bộ Công an là cơ quan của Chính phủ Việt Nam thực hiện chức năng quản lý nhà nước về bảo vệ an ninh quốc gia, bảo đảm trật tự an toàn xã hội.',
  sameAs: ['https://bocongan.gov.vn', 'https://mps.gov.vn'],
  address: {
    '@type': 'PostalAddress',
    streetAddress: '44 Yết Kiêu',
    addressLocality: 'Cửa Nam',
    addressRegion: 'Hà Nội',
    addressCountry: 'VN',
  },
  contactPoint: [
    {
      '@type': 'ContactPoint',
      telephone: '+84-113',
      contactType: 'Emergency',
      areaServed: 'VN',
      availableLanguage: 'Vietnamese',
    },
    {
      '@type': 'ContactPoint',
      email: 'bandoc@mps.gov.vn',
      contactType: 'Customer Service',
      areaServed: 'VN',
    },
  ],
};

export default async function PublicLayout({ children }) {
  const { settings, visits } = await getBootstrap();

  return (
    <>
      <script
        type="application/ld+json"
        dangerouslySetInnerHTML={{ __html: JSON.stringify(ORGANIZATION_LD) }}
      />

      {/* ============= VỆT CON TRỎ (chỉ máy có chuột) ============= */}
      {[1, 2, 3, 4, 5, 6, 7, 8].map((i) => (
        <div key={i} className={`trail-dot t${i}`} aria-hidden="true" />
      ))}

      {/* ============= MÀN HÌNH CHỜ ============= */}
      <div id="siteLoader" aria-hidden="true">
        <div className="sl-bg" />
        <div className="sl-mesh" />
        <div className="sl-center">
          <div className="sl-orbit"><span /><span /></div>
          {/* eslint-disable-next-line @next/next/no-img-element */}
          <img className="sl-emblem" src="/images/emblem/cand-emblem.svg" alt="" />
          <div className="sl-wordmark">
            <span className="sl-w-line sl-w-l1">BỘ CÔNG AN</span>
            <span className="sl-w-line sl-w-l2">NƯỚC CỘNG HOÀ XÃ HỘI CHỦ NGHĨA VIỆT NAM</span>
          </div>
          <div className="sl-progress"><span className="sl-progress-bar" /></div>
        </div>
      </div>

      {/* ============= TIẾN TRÌNH CUỘN + LÊN ĐẦU TRANG ============= */}
      <div id="scrollProgress" aria-hidden="true" />
      <button id="backToTop" aria-label="Lên đầu trang" type="button">
        <i className="fa-solid fa-arrow-up" />
      </button>

      {/* ============= NỀN ĐỘNG ============= */}
      <div id="vantaBg" aria-hidden="true" />
      <div className="bg-stage" aria-hidden="true">
        <div className="bg-mesh">
          <div className="bg-mesh-blob m1" />
          <div className="bg-mesh-blob m2" />
          <div className="bg-mesh-blob m3" />
          <div className="bg-mesh-blob m4" />
        </div>
        <div className="bg-particles" id="bgParticles" />
      </div>
      <div className="bg-grain-overlay" aria-hidden="true" />

      {/* Ngày được tính ở máy chủ theo giờ VN rồi truyền xuống, tránh lệch hydration. */}
      <SiteHeader settings={settings} todayLabel={vnTodayLabel()} />

      <main id="mainContent">{children}</main>

      {/* ============= THANH TRỢ NĂNG ============= */}
      <div className="a11y-toolbar" id="a11yToolbar" role="toolbar" aria-label="Công cụ trợ năng">
        <div className="a11y-panel">
          <button className="a11y-btn" id="a11yIncrease" title="Tăng cỡ chữ" aria-label="Tăng cỡ chữ">A+</button>
          <button className="a11y-btn" id="a11yDecrease" title="Giảm cỡ chữ" aria-label="Giảm cỡ chữ">A-</button>
          <button className="a11y-btn" id="a11yReset" title="Mặc định" aria-label="Khôi phục cỡ chữ">
            <i className="fa-solid fa-rotate" />
          </button>
          <button className="a11y-btn" id="a11yContrast" title="Tương phản cao" aria-label="Bật/tắt chế độ tương phản cao">
            <i className="fa-solid fa-circle-half-stroke" />
          </button>
          <button className="a11y-btn" id="a11yRead" title="Đọc trang" aria-label="Đọc nội dung trang">
            <i className="fa-solid fa-volume-high" />
          </button>
          <button className="a11y-btn" id="a11yPrint" title="In trang" aria-label="In trang">
            <i className="fa-solid fa-print" />
          </button>
        </div>
        <button
          className="a11y-btn a11y-toolbar-toggle"
          id="a11yToggle"
          title="Trợ năng"
          aria-label="Mở công cụ trợ năng"
          aria-expanded="false"
        >
          <i className="fa-solid fa-universal-access text-xl" />
        </button>
      </div>

      <SiteFooter settings={settings} visits={visits} />

      <ClientEffects />
      <ServiceWorkerRegister />
    </>
  );
}
