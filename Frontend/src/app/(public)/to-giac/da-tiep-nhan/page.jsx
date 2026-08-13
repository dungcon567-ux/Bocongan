import Link from 'next/link';
import '@/styles/pages/crime-report-success.css';
import { apiGetOrNull } from '@/lib/api';

// Phụ thuộc mã hồ sơ trên URL nên không cache.
export const dynamic = 'force-dynamic';

export const metadata = {
  robots: { index: false, follow: false },
};

export default async function CrimeReportSuccessPage({ searchParams }) {
  const params = await searchParams;
  const caseNo = (params?.case || '').trim();

  const report = caseNo
    ? await apiGetOrNull(`/crime-reports/${encodeURIComponent(caseNo)}`, {}, { revalidate: false })
    : null;

  return (
    <section className="dx-section" style={{ paddingTop: '6rem', minHeight: '80vh', display: 'flex', alignItems: 'center' }}>
      <div className="dx-container-narrow w-100">
        <div className="dx-card dx-card--pad text-center" style={{ padding: '4rem 2.5rem' }} data-aos="zoom-in">
          {report ? (
            <>
              <div className="success-orb"><i className="fa-solid fa-check" /></div>
              <h1 className="dx-title" style={{ fontSize: 'clamp(1.8rem, 4vw, 2.6rem)', marginBottom: '.8rem' }}>
                Đã <span className="grad">tiếp nhận</span> tin báo
              </h1>
              <p style={{ color: 'var(--d-text-mute)', lineHeight: 1.7, margin: '0 auto 2rem', maxWidth: 480 }}>
                Cảm ơn bạn đã cung cấp thông tin. Lực lượng Công an sẽ xem xét và xử lý tin báo của bạn
                theo quy định.
              </p>

              <div className="case-no-box">
                <div className="cnb-label">Mã hồ sơ của bạn</div>
                <div className="cnb-code">{report.case_no}</div>
                <div className="cnb-meta">Trạng thái: <strong>{report.status_label}</strong></div>
                <div className="cnb-hint">Vui lòng lưu lại mã này để theo dõi tiến độ xử lý.</div>
              </div>
            </>
          ) : (
            <>
              <div className="warn-orb"><i className="fa-solid fa-circle-question" /></div>
              <h1 className="dx-title" style={{ fontSize: 'clamp(1.8rem, 4vw, 2.6rem)', marginBottom: '.8rem' }}>
                Không tìm thấy <span className="grad">mã hồ sơ</span>
              </h1>
              <p style={{ color: 'var(--d-text-mute)', lineHeight: 1.7, margin: '0 auto 2rem', maxWidth: 480 }}>
                Mã hồ sơ không tồn tại hoặc đã hết hiệu lực truy vấn. Vui lòng kiểm tra lại mã hoặc liên hệ{' '}
                <strong style={{ color: 'var(--d-gold)', fontFamily: "'JetBrains Mono', monospace" }}>
                  069.2342593
                </strong>.
              </p>
            </>
          )}

          <div className="d-flex flex-wrap justify-content-center gap-3 mt-4">
            <Link href="/" className="dx-btn dx-btn-primary"><i className="fa-solid fa-house" /> Về trang chủ</Link>
            <Link href="/to-giac" className="dx-btn dx-btn-ghost">
              <i className="fa-solid fa-plus" /> Gửi tin báo {report ? 'khác' : 'mới'}
            </Link>
          </div>
        </div>
      </div>
    </section>
  );
}
