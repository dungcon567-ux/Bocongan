import Link from 'next/link';

export const metadata = {
  title: 'Không tìm thấy trang',
  robots: { index: false, follow: false },
};

export default function NotFound() {
  return (
    <section className="dx-section" style={{ minHeight: '70vh', display: 'grid', placeItems: 'center' }}>
      <div className="dx-container-narrow text-center">
        <div className="font-display text-cand-red" style={{ fontSize: 'clamp(6rem, 18vw, 14rem)', lineHeight: 1 }}>
          404
        </div>
        <span className="rule-gold center" />
        <h1 className="dx-title" style={{ fontSize: 'clamp(1.6rem, 4vw, 2.4rem)' }}>
          Không tìm thấy <span className="grad">trang</span>
        </h1>
        <p className="dx-lead">
          Trang bạn yêu cầu không tồn tại hoặc đã được di chuyển đến địa chỉ khác.
        </p>
        <div className="d-flex flex-wrap justify-content-center gap-3 mt-4">
          <Link href="/" className="dx-btn dx-btn-primary"><i className="fa-solid fa-house" /> Về trang chủ</Link>
          <Link href="/tin-tuc" className="dx-btn dx-btn-ghost"><i className="fa-solid fa-newspaper" /> Đọc tin tức</Link>
        </div>
      </div>
    </section>
  );
}
