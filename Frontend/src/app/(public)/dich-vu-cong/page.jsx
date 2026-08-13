import Link from 'next/link';
import '@/styles/pages/services.css';
import { apiGet } from '@/lib/api';

export const revalidate = 300;

export const metadata = {
  title: 'Dịch vụ công trực tuyến',
  description:
    'Thủ tục hành chính được số hoá toàn diện, phục vụ Nhân dân 24/7 trên cổng dịch vụ công và ứng dụng VNeID.',
  alternates: { canonical: '/dich-vu-cong' },
};

const PALETTES = [
  { from: '#a8071a', to: '#7a0712', shadow: 'rgba(168,7,26,.4)' },
  { from: '#0d9488', to: '#0f766e', shadow: 'rgba(13,148,136,.4)' },
  { from: '#7c3aed', to: '#6d28d9', shadow: 'rgba(124,58,237,.4)' },
  { from: '#d4a017', to: '#a37b1a', shadow: 'rgba(212,160,23,.4)' },
  { from: '#1e40af', to: '#1e3a8a', shadow: 'rgba(30,64,175,.4)' },
  { from: '#dc2626', to: '#991b1b', shadow: 'rgba(220,38,38,.4)' },
];

const STEPS = [
  { icon: 'mobile-screen', title: 'Đăng ký VNeID', desc: 'Cài đặt và đăng ký tài khoản định danh điện tử mức độ 2.' },
  { icon: 'magnifying-glass', title: 'Chọn dịch vụ', desc: 'Tra cứu và chọn dịch vụ công cần thực hiện trên cổng DVC.' },
  { icon: 'pen-to-square', title: 'Khai hồ sơ', desc: 'Điền thông tin và đính kèm tài liệu theo hướng dẫn.' },
  { icon: 'circle-check', title: 'Nhận kết quả', desc: 'Theo dõi tiến độ và nhận kết quả tại nhà hoặc trên ứng dụng.' },
];

export default async function ServicesPage() {
  const { data: services = [] } = await apiGet('/services', {}, { revalidate: 300 });

  return (
    <>
      <section className="dx-section" style={{ paddingTop: '5rem', paddingBottom: '3rem' }}>
        <div className="dx-container">
          <div className="dx-crumb">
            <Link href="/"><i className="fa-solid fa-house me-1" />Trang chủ</Link>
            <i className="fa-solid fa-chevron-right sep" />
            <span className="dx-grad" style={{ fontWeight: 700 }}>Dịch vụ công</span>
          </div>
          <div className="dx-head">
            <span className="dx-kicker"><span className="dot" /> Đề án 06 · Chính phủ số</span>
            <h1 className="dx-title">Dịch vụ công <span className="grad">trực tuyến</span></h1>
            <p className="dx-lead">
              Thủ tục hành chính được số hoá toàn diện, phục vụ Nhân dân 24/7 trên cổng dịch vụ công
              và ứng dụng VNeID.
            </p>
          </div>

          <div className="svc-stats" data-aos="fade-up">
            <div className="ss-item">
              <div className="ss-ico"><i className="fa-solid fa-mobile-screen" /></div>
              <div className="ss-num" data-counter="50000000">0</div>
              <div className="ss-lbl">Tài khoản VNeID</div>
            </div>
            <div className="ss-item">
              <div className="ss-ico"><i className="fa-solid fa-bolt" /></div>
              <div className="ss-num" data-counter={services.length}>0</div>
              <div className="ss-lbl">Dịch vụ trực tuyến</div>
            </div>
            <div className="ss-item">
              <div className="ss-ico"><i className="fa-solid fa-clock" /></div>
              <div className="ss-num">24/7</div>
              <div className="ss-lbl">Phục vụ liên tục</div>
            </div>
          </div>
        </div>
      </section>

      <section className="dx-section" style={{ paddingTop: 0 }}>
        <div className="dx-container">
          <div className="svc-grid-page">
            {services.map((svc, i) => {
              const p = PALETTES[i % PALETTES.length];
              return (
                <a
                  key={svc.id}
                  className="svc-card-page"
                  href={svc.url || '#'}
                  {...(svc.url ? { target: '_blank', rel: 'noopener' } : {})}
                  data-aos="fade-up"
                  data-aos-delay={(i % 4) * 70}
                  style={{ '--svc-from': p.from, '--svc-to': p.to, '--svc-shadow': p.shadow }}
                >
                  <div className="scp-head">
                    <div className="scp-ico"><i className={`fa-solid fa-${svc.icon || 'bolt'}`} /></div>
                    <i className="fa-solid fa-arrow-up-right-from-square scp-ext" />
                  </div>
                  <h3>{svc.name}</h3>
                  <p>{svc.description}</p>
                  <div className="scp-link">Truy cập dịch vụ <i className="fa-solid fa-arrow-right" /></div>
                </a>
              );
            })}
          </div>
        </div>
      </section>

      <section className="dx-section">
        <div className="dx-container">
          <div className="dx-head">
            <span className="dx-kicker"><span className="dot" /> Hướng dẫn</span>
            <h2 className="dx-title">4 bước thực hiện <span className="grad">dịch vụ công</span></h2>
          </div>

          <div className="steps-grid">
            {STEPS.map((step, i) => (
              <div className="step-card" key={step.title} data-aos="fade-up" data-aos-delay={i * 120}>
                <div className="step-num">{i + 1}</div>
                <div className="step-ico"><i className={`fa-solid fa-${step.icon}`} /></div>
                <h4>{step.title}</h4>
                <p>{step.desc}</p>
                {i < 3 && <span className="step-line" />}
              </div>
            ))}
          </div>
        </div>
      </section>
    </>
  );
}
