import Link from 'next/link';
import '@/styles/pages/contact.css';
import ContactForm from '@/components/ContactForm';
import { apiGet } from '@/lib/api';
import { excerpt } from '@/lib/format';
import { getBootstrap } from '@/lib/site';

export const revalidate = 300;

export const metadata = {
  title: 'Liên hệ',
  description:
    'Cổng thông tin điện tử Bộ Công an tiếp nhận mọi ý kiến phản ánh, kiến nghị của tổ chức và công dân.',
  alternates: { canonical: '/lien-he' },
};

const MAP_SRC =
  'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3724.6!2d105.8388!3d21.0211!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2sB%E1%BB%99%20C%C3%B4ng%20an!5e0!3m2!1svi!2s!4v1700000000000';

export default async function ContactPage() {
  const [{ data: hotlines = [] }, { settings }] = await Promise.all([
    apiGet('/hotlines', {}, { revalidate: 300 }),
    getBootstrap(),
  ]);

  return (
    <>
      <section className="dx-section" style={{ paddingTop: '5rem', paddingBottom: '3rem' }}>
        <div className="dx-container">
          <div className="dx-crumb">
            <Link href="/"><i className="fa-solid fa-house me-1" />Trang chủ</Link>
            <i className="fa-solid fa-chevron-right sep" />
            <span className="dx-grad" style={{ fontWeight: 700 }}>Liên hệ</span>
          </div>
          <div className="dx-head">
            <span className="dx-kicker"><span className="dot" /> Đường dây nóng · Góp ý</span>
            <h1 className="dx-title">Liên hệ &amp; <span className="grad">Phản ánh</span></h1>
            <p className="dx-lead">
              Cổng thông tin điện tử Bộ Công an lắng nghe và tiếp nhận mọi ý kiến phản ánh, kiến nghị của
              tổ chức và công dân về công tác bảo đảm an ninh, trật tự.
            </p>
          </div>
        </div>
      </section>

      <section className="dx-section" style={{ paddingTop: 0 }}>
        <div className="dx-container">
          <h2 className="dx-title text-center" style={{ fontSize: '1.6rem', marginBottom: '2rem' }}>
            Đường dây <span className="grad">khẩn cấp 24/7</span>
          </h2>
          <div className="hot-grid">
            {hotlines.map((h, i) => (
              <a
                key={h.id}
                href={`tel:${String(h.phone).replace(/[^0-9]/g, '')}`}
                className="hot-tile"
                data-aos="fade-up"
                data-aos-delay={(i % 5) * 80}
              >
                <div className="ht-ico"><i className={`fa-solid fa-${h.icon}`} /></div>
                <div className="ht-num">{h.phone}</div>
                <h4>{h.name}</h4>
                <p>{excerpt(h.description, 70)}</p>
              </a>
            ))}
          </div>
        </div>
      </section>

      <section className="dx-section">
        <div className="dx-container">
          <div className="row g-4">
            <div className="col-lg-5" data-aos="fade-right">
              <div className="dx-card dx-card--pad" style={{ padding: '2rem' }}>
                <span className="dx-kicker"><span className="dot" /> Thông tin</span>
                <h2 className="dx-title" style={{ fontSize: 'clamp(1.4rem, 3vw, 2rem)', marginTop: '1rem' }}>
                  Trụ sở <span className="grad">Bộ Công an</span>
                </h2>

                <div className="info-list">
                  <div className="info-item">
                    <div className="ii-ico"><i className="fa-solid fa-location-dot" /></div>
                    <div>
                      <div className="ii-lbl">Địa chỉ</div>
                      <div className="ii-val">{settings.address || '44 Yết Kiêu, Cửa Nam, Hà Nội'}</div>
                      <div className="ii-sub">{settings.address_alt || '96 Nguyễn Du, Hà Nội'}</div>
                    </div>
                  </div>
                  <div className="info-item">
                    <div className="ii-ico"><i className="fa-solid fa-envelope" /></div>
                    <div>
                      <div className="ii-lbl">Email</div>
                      <a className="ii-val ii-link" href={`mailto:${settings.email || ''}`}>
                        {settings.email || 'bandoc@mps.gov.vn'}
                      </a>
                    </div>
                  </div>
                  <div className="info-item">
                    <div className="ii-ico"><i className="fa-solid fa-globe" /></div>
                    <div>
                      <div className="ii-lbl">Website chính thức</div>
                      <div className="ii-val">bocongan.gov.vn · mps.gov.vn</div>
                    </div>
                  </div>
                </div>

                <div className="map-frame">
                  <iframe
                    src={MAP_SRC}
                    title="Bản đồ trụ sở Bộ Công an"
                    loading="lazy"
                    referrerPolicy="no-referrer-when-downgrade"
                  />
                </div>
              </div>
            </div>

            <div className="col-lg-7" data-aos="fade-left">
              <div className="dx-card dx-card--pad" style={{ padding: '2.5rem' }}>
                <span className="dx-kicker"><span className="dot" /> Phản ánh</span>
                <h2 className="dx-title" style={{ fontSize: 'clamp(1.4rem, 3vw, 2rem)', marginTop: '1rem' }}>
                  Gửi <span className="grad">ý kiến phản ánh</span>
                </h2>
                <p style={{ color: 'var(--d-text-mute)', fontSize: 14, marginBottom: '1.5rem' }}>
                  Vui lòng cung cấp thông tin chính xác để chúng tôi xử lý nhanh nhất.
                </p>

                <ContactForm />
              </div>
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
