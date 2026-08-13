import Link from 'next/link';
import '@/styles/pages/about.css';
import { apiGet } from '@/lib/api';

export const revalidate = 300;

export const metadata = {
  title: 'Giới thiệu Bộ Công an',
  description:
    'Lực lượng vũ trang nhân dân, làm nòng cốt trong sự nghiệp bảo vệ an ninh quốc gia, bảo đảm trật tự an toàn xã hội.',
  alternates: { canonical: '/gioi-thieu' },
};

/** 6 điều Bác Hồ dạy CAND — phần in đậm tách riêng để không phải nhúng HTML thô. */
const BAC_TEACHINGS = [
  ['Đối với ', 'tự mình', ', phải cần, kiệm, liêm, chính.'],
  ['Đối với ', 'đồng sự', ', phải thân ái, giúp đỡ.'],
  ['Đối với ', 'Chính phủ', ', phải tuyệt đối trung thành.'],
  ['Đối với ', 'nhân dân', ', phải kính trọng, lễ phép.'],
  ['Đối với ', 'công việc', ', phải tận tụy.'],
  ['Đối với ', 'địch', ', phải cương quyết, khôn khéo.'],
];

export default async function AboutPage() {
  const { minister, deputy_ministers: deputyMinisters = [], departments = [] } = await apiGet(
    '/about',
    {},
    { revalidate: 300 }
  );

  return (
    <>
      <section className="dx-section" style={{ paddingTop: '5rem', paddingBottom: '3rem' }}>
        <div className="dx-container">
          <div className="dx-crumb">
            <Link href="/"><i className="fa-solid fa-house me-1" />Trang chủ</Link>
            <i className="fa-solid fa-chevron-right sep" />
            <span className="dx-grad" style={{ fontWeight: 700 }}>Giới thiệu</span>
          </div>
          <div className="dx-head">
            <span className="dx-kicker"><span className="dot" /> Tổ chức · Lãnh đạo</span>
            <h1 className="dx-title">Giới thiệu <span className="grad">Bộ Công an</span></h1>
            <p className="dx-lead">
              Lực lượng vũ trang nhân dân, làm nòng cốt trong sự nghiệp bảo vệ an ninh quốc gia,
              bảo đảm trật tự an toàn xã hội.
            </p>
          </div>
        </div>
      </section>

      <section className="dx-section" style={{ paddingTop: 0 }}>
        <div className="dx-container">
          <div className="row g-4 align-items-stretch">
            <div className="col-lg-7" data-aos="fade-right">
              <div className="dx-card dx-card--pad" style={{ padding: '2.5rem' }}>
                <span className="dx-kicker"><span className="dot" /> Vị trí · Chức năng</span>
                <h2 className="dx-title" style={{ fontSize: 'clamp(1.5rem, 3vw, 2.2rem)', marginTop: '1rem' }}>
                  Lực lượng vũ trang <span className="grad">trọng yếu</span>
                </h2>
                <div className="prose-vn">
                  <p>
                    Công an nhân dân Việt Nam là lực lượng vũ trang nhân dân, làm nòng cốt trong sự nghiệp
                    bảo vệ an ninh quốc gia, bảo đảm trật tự an toàn xã hội, đấu tranh phòng, chống tội phạm
                    và vi phạm pháp luật.
                  </p>
                  <p>
                    Bộ Công an là cơ quan của Chính phủ thực hiện chức năng quản lý nhà nước về bảo vệ an ninh
                    quốc gia, bảo đảm trật tự an toàn xã hội; phòng cháy, chữa cháy và cứu nạn, cứu hộ;
                    thi hành án hình sự và hỗ trợ tư pháp; quản lý nhà nước các dịch vụ công thuộc phạm vi
                    quản lý của Bộ.
                  </p>
                  <blockquote>
                    Sáu điều Bác Hồ dạy Công an nhân dân — kim chỉ nam soi sáng cho mọi cán bộ, chiến sĩ
                    trong sự nghiệp bảo vệ Tổ quốc và phục vụ Nhân dân.
                  </blockquote>
                </div>
              </div>
            </div>

            <div className="col-lg-5" data-aos="fade-left">
              <div className="bac-card">
                <span className="dx-kicker"><span className="dot" /> 6 điều Bác Hồ dạy CAND</span>
                <h3>Tư cách người <span className="dx-grad">Công an cách mệnh</span></h3>
                <ol className="bac-list">
                  {BAC_TEACHINGS.map(([before, bold, after], i) => (
                    <li key={bold}>
                      <span className="num">{String(i + 1).padStart(2, '0')}</span>
                      <span className="txt">
                        {before}
                        <strong>{bold}</strong>
                        {after}
                      </span>
                    </li>
                  ))}
                </ol>
              </div>
            </div>
          </div>
        </div>
      </section>

      {minister && (
        <section className="dx-section">
          <div className="dx-container">
            <div className="dx-head">
              <span className="dx-kicker"><span className="dot" /> Người đứng đầu</span>
              <h2 className="dx-title">Bộ trưởng <span className="grad">Bộ Công an</span></h2>
            </div>

            <div className="minister-spotlight" data-aos="fade-up">
              <div className="ms-photo">
                {/* eslint-disable-next-line @next/next/no-img-element */}
                {minister.avatar && <img src={minister.avatar} alt={minister.full_name} />}
                <span className="ms-rank">{minister.rank}</span>
              </div>
              <div className="ms-body">
                <span className="dx-kicker"><span className="dot" /> Đương nhiệm · Nhiệm kỳ 2026—2031</span>
                <h3>{minister.full_name}</h3>
                <p className="ms-pos">{minister.position}</p>
                <dl className="ms-meta">
                  <div className="ms-item"><dt>Năm sinh</dt><dd>{minister.year_of_birth}</dd></div>
                  <div className="ms-item"><dt>Dân tộc</dt><dd>{minister.ethnicity}</dd></div>
                  <div className="ms-item" style={{ gridColumn: 'span 2' }}><dt>Quê quán</dt><dd>{minister.hometown}</dd></div>
                  <div className="ms-item" style={{ gridColumn: 'span 2' }}><dt>Đảng</dt><dd>{minister.party_position}</dd></div>
                </dl>
                {minister.biography && <p className="ms-bio">{minister.biography}</p>}
              </div>
            </div>
          </div>
        </section>
      )}

      <section className="dx-section">
        <div className="dx-container">
          <div className="dx-head">
            <span className="dx-kicker"><span className="dot" /> Tập thể lãnh đạo</span>
            <h2 className="dx-title">Các Thứ trưởng <span className="grad">Bộ Công an</span></h2>
          </div>

          <div className="dep-grid">
            {deputyMinisters.map((leader, i) => (
              <article className="dep-card" key={leader.id} data-aos="fade-up" data-aos-delay={(i % 3) * 100}>
                <div className="dep-photo">
                  {leader.avatar ? (
                    // eslint-disable-next-line @next/next/no-img-element
                    <img src={leader.avatar} alt={leader.full_name} />
                  ) : (
                    <div className="dep-photo-fallback"><i className="fa-solid fa-user-shield" /></div>
                  )}
                  <span className="dep-rank">{leader.rank}</span>
                </div>
                <div className="dep-body">
                  <h3>{leader.full_name}</h3>
                  <p className="dep-pos">{leader.position}</p>
                  <dl>
                    <div><dt>Sinh năm</dt><dd>{leader.year_of_birth}</dd></div>
                    <div><dt>Quê quán</dt><dd>{leader.hometown}</dd></div>
                    <div><dt>Đảng</dt><dd>{leader.party_position}</dd></div>
                  </dl>
                </div>
              </article>
            ))}
          </div>
        </div>
      </section>

      <section className="dx-section">
        <div className="dx-container">
          <div className="dx-head">
            <span className="dx-kicker"><span className="dot" /> Cơ cấu tổ chức</span>
            <h2 className="dx-title">{departments.length} đơn vị <span className="grad">trực thuộc</span></h2>
            <p className="dx-lead">Theo Nghị định số 02/2025/NĐ-CP của Chính phủ về cơ cấu tổ chức Bộ Công an.</p>
          </div>

          <div className="dx-org">
            {departments.map((d, i) => (
              <Link
                key={d.id}
                className="dx-org-cell"
                href="/don-vi"
                data-aos="zoom-in"
                data-aos-delay={(i % 6) * 40}
              >
                <div className="oc-ico"><i className={`fa-solid fa-${d.icon || 'building-shield'}`} /></div>
                <div className="min-w-0">
                  {d.short_name && <span className="oc-code">{d.short_name}</span>}
                  <h4>{d.name}</h4>
                </div>
              </Link>
            ))}
          </div>

          <div className="text-center mt-5" data-aos="fade-up">
            <Link href="/don-vi" className="dx-btn dx-btn-primary">
              <i className="fa-solid fa-arrow-right" /> Chi tiết các đơn vị
            </Link>
          </div>
        </div>
      </section>
    </>
  );
}
