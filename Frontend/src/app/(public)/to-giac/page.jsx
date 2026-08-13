import Link from 'next/link';
import '@/styles/pages/crime-report-create.css';
import CrimeReportForm from '@/components/CrimeReportForm';
import { apiGet } from '@/lib/api';

export const revalidate = 3600;

export const metadata = {
  title: 'Tố giác tội phạm',
  description: 'Tiếp nhận tin báo, tố giác tội phạm và kiến nghị khởi tố từ công dân',
  alternates: { canonical: '/to-giac' },
};

const OTHER_HOTLINES = [
  ['PCCC', '114'],
  ['An ninh mạng', '069.2348560'],
  ['Bộ Công an', '069.2342593'],
];

export default async function CrimeReportPage() {
  const meta = await apiGet('/crime-reports/meta', {}, { revalidate: 3600 })
    .catch(() => ({ categories: {}, attachments: {} }));

  return (
    <>
      <section className="dx-section" style={{ paddingTop: '5rem', paddingBottom: '3rem' }}>
        <div className="dx-container">
          <div className="dx-crumb">
            <Link href="/"><i className="fa-solid fa-house me-1" />Trang chủ</Link>
            <i className="fa-solid fa-chevron-right sep" />
            <span className="dx-grad" style={{ fontWeight: 700 }}>Tố giác tội phạm</span>
          </div>
          <div className="dx-head">
            <span className="dx-kicker"><span className="dot" /> Tiếp nhận tin báo từ Nhân dân</span>
            <h1 className="dx-title">Tố giác <span className="grad">tội phạm</span></h1>
            <p className="dx-lead">
              Cổng tiếp nhận tin báo, tố giác tội phạm và kiến nghị khởi tố. Mọi thông tin được bảo mật.
            </p>
          </div>
        </div>
      </section>

      <section className="dx-section" style={{ paddingTop: 0 }}>
        <div className="dx-container">
          <div className="row g-4">
            <aside className="col-lg-4">
              <div className="dx-card dx-card--pad mb-4" data-aos="fade-up">
                <div className="cr-h"><i className="fa-solid fa-shield-halved" /> Cam kết bảo mật</div>
                <ul className="cr-list">
                  <li><i className="fa-solid fa-check" /> Mọi thông tin được bảo mật theo quy định</li>
                  <li><i className="fa-solid fa-check" /> Hỗ trợ tố giác ẩn danh</li>
                  <li><i className="fa-solid fa-check" /> Phản hồi trong 7 ngày làm việc</li>
                  <li><i className="fa-solid fa-check" /> Mã hồ sơ để theo dõi tiến độ</li>
                </ul>
              </div>

              <div className="emergency-panel" data-aos="fade-up" data-aos-delay="100">
                <i className="fa-solid fa-triangle-exclamation" />
                <h4>Trường hợp khẩn cấp</h4>
                <p>Vui lòng gọi ngay <strong>113</strong> để được hỗ trợ kịp thời.</p>
                <a href="tel:113" className="dx-btn dx-btn-danger" style={{ padding: '.7rem 1.3rem', fontSize: 13 }}>
                  <i className="fa-solid fa-phone-volume" /> Gọi 113
                </a>
              </div>

              <div className="dx-card dx-card--pad mt-4" data-aos="fade-up" data-aos-delay="200">
                <div className="cr-h"><i className="fa-solid fa-phone" /> Đường dây nóng khác</div>
                <ul className="hot-list">
                  {OTHER_HOTLINES.map(([label, phone]) => (
                    <li key={phone}><span>{label}</span><strong>{phone}</strong></li>
                  ))}
                </ul>
              </div>
            </aside>

            <div className="col-lg-8">
              <div className="dx-card dx-card--pad" style={{ padding: '2.5rem' }} data-aos="fade-up">
                <span className="dx-kicker"><span className="dot" /> Mẫu tố giác online</span>
                <h2 className="dx-title" style={{ fontSize: 'clamp(1.5rem, 3vw, 2.2rem)', marginTop: '1rem' }}>
                  Cung cấp <span className="grad">thông tin</span>
                </h2>

                <CrimeReportForm
                  categories={meta.categories || {}}
                  attachmentRules={meta.attachments || {}}
                />
              </div>
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
