import Link from 'next/link';
import '@/styles/pages/home.css';
import HeroLogo from '@/components/home/HeroLogo';
import HomeModals from '@/components/home/HomeModals';
import { apiGet } from '@/lib/api';
import { formatNumber, timeAgo, excerpt } from '@/lib/format';
import { getBootstrap } from '@/lib/site';

export const revalidate = 60;

export async function generateMetadata() {
  const { settings } = await getBootstrap();
  return {
    title: settings.site_name || 'Bộ Công an Việt Nam',
    description: settings.site_slogan || '',
    alternates: { canonical: '/' },
  };
}

const SERVICE_PALETTES = [
  ['#a8071a', '#7a0712'],
  ['#0d9488', '#0f766e'],
  ['#7c3aed', '#6d28d9'],
  ['#d4a017', '#a37b1a'],
  ['#1e40af', '#1e3a8a'],
  ['#dc2626', '#991b1b'],
];

const STAT_CARDS = [
  { icon: 'newspaper', key: 'posts', label: 'Bài viết' },
  { icon: 'user-tie', key: 'leaders', label: 'Lãnh đạo' },
  { icon: 'building-shield', key: 'departments', label: 'Cục/Vụ' },
  { icon: 'bolt', key: 'services', label: 'Dịch vụ công' },
];

export default async function HomePage() {
  const [home, crimeMeta] = await Promise.all([
    apiGet('/home', {}, { revalidate: 60 }),
    apiGet('/crime-reports/meta', {}, { revalidate: 3600 }).catch(() => ({ categories: {} })),
  ]);

  const {
    featured_posts: featuredPosts = [],
    services = [],
    hotlines = [],
    departments = [],
    minister,
    deputy_ministers: deputyMinisters = [],
    stats = {},
  } = home;

  return (
    <>
      {/* ============== 1. HERO ============== */}
      <section className="dx-section home-hero" style={{ paddingTop: '5rem', paddingBottom: '3rem', overflow: 'hidden' }}>
        <div className="home-hero-mesh" aria-hidden="true">
          <div className="hh-blob hh-b1" />
          <div className="hh-blob hh-b2" />
          <div className="hh-blob hh-b3" />
        </div>

        <div className="dx-container" style={{ position: 'relative', zIndex: 4 }}>
          <div className="hero-split">
            <div className="hero-left">
              <span className="dx-kicker" data-aos="fade-right">
                <span className="dot" /> Cộng hoà XHCN Việt Nam · Nhiệm kỳ 2026—2031
              </span>
              <h1 className="dx-title hero-title-left" data-aos="fade-right" data-aos-delay="100">
                Bộ Công an <span className="grad">Việt Nam</span>
              </h1>
              <p className="dx-lead hero-lead-left" data-aos="fade-right" data-aos-delay="200">
                Cổng thông tin điện tử chính thức của Bộ Công an — nơi tiếp nhận, công bố và phục vụ
                Nhân dân về công tác bảo đảm an ninh quốc gia, trật tự an toàn xã hội.
              </p>
              <div className="hero-cta-row" data-aos="fade-right" data-aos-delay="300">
                <Link href="/tin-tuc" className="dx-btn dx-btn-primary magnetic">
                  <span className="magnetic-inner">
                    <i className="fa-solid fa-newspaper" /> Tin tức mới nhất
                  </span>
                </Link>
                <button
                  type="button"
                  className="dx-btn dx-btn-ghost magnetic"
                  data-bs-toggle="modal"
                  data-bs-target="#crimeReportModal"
                >
                  <span className="magnetic-inner">
                    <i className="fa-solid fa-bullhorn" /> Tố giác tội phạm
                  </span>
                </button>
              </div>
            </div>

            <HeroLogo />
          </div>

          <div className="row g-4 mt-2">
            {STAT_CARDS.map((card, i) => (
              <div className="col-6 col-lg-3" key={card.key}>
                <div className="dx-card dx-card--pad text-center" data-aos="fade-up" data-aos-delay={i * 70}>
                  <div className="stat-ico"><i className={`fa-solid fa-${card.icon}`} /></div>
                  <div className="stat-num" data-counter={stats[card.key] ?? 0}>0</div>
                  <div className="stat-lbl">{card.label}</div>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* ============== 2. TIN NỔI BẬT ============== */}
      {featuredPosts.length > 0 && (
        <section className="dx-section">
          <div className="dx-container">
            <div className="dx-head">
              <span className="dx-kicker"><span className="dot" /> Tin nổi bật</span>
              <h2 className="dx-title">Hoạt động <span className="grad">Bộ Công an</span></h2>
              <p className="dx-lead">
                Cập nhật các hoạt động chỉ đạo, điều hành quan trọng của lãnh đạo Bộ và toàn lực lượng CAND.
              </p>
            </div>

            <div className="row g-4">
              {featuredPosts.slice(0, 6).map((post, i) => (
                <div className="col-md-6 col-lg-4" key={post.id}>
                  <Link
                    href={`/tin-tuc/${post.slug}`}
                    className="dx-card home-news-card"
                    data-aos="fade-up"
                    data-aos-delay={(i % 3) * 80}
                  >
                    <div className="hnc-thumb">
                      {post.thumbnail ? (
                        // eslint-disable-next-line @next/next/no-img-element
                        <img src={post.thumbnail} alt={post.title} loading="lazy" />
                      ) : (
                        <div
                          className="hnc-fall"
                          style={{
                            background: `linear-gradient(135deg, ${post.category?.color || '#a8071a'}, #0d1929)`,
                          }}
                        >
                          <i className={`fa-solid fa-${post.category?.icon || 'newspaper'}`} />
                        </div>
                      )}
                      {post.category?.name && <span className="hnc-tag">{post.category.name}</span>}
                    </div>

                    <div className="hnc-body">
                      <h3>{post.title}</h3>
                      {post.excerpt && <p>{excerpt(post.excerpt, 100)}</p>}
                      <div className="hnc-meta">
                        <span><i className="fa-regular fa-clock" /> {timeAgo(post.published_at)}</span>
                        <span><i className="fa-regular fa-eye" /> {formatNumber(post.views)}</span>
                      </div>
                    </div>
                  </Link>
                </div>
              ))}
            </div>

            <div className="text-center mt-5" data-aos="fade-up">
              <Link href="/tin-tuc" className="dx-btn dx-btn-ghost">
                Xem tất cả tin tức <i className="fa-solid fa-arrow-right" />
              </Link>
            </div>
          </div>
        </section>
      )}

      {/* ============== 3. LÃNH ĐẠO ============== */}
      <section className="dx-section">
        <div className="dx-container">
          <div className="dx-head">
            <span className="dx-kicker"><span className="dot" /> Tổ chức</span>
            <h2 className="dx-title">Lãnh đạo <span className="grad">Bộ Công An</span></h2>
            <p className="dx-lead">
              Tập thể lãnh đạo Bộ Công an nhiệm kỳ 2026—2031, kiên định lập trường tư tưởng vì An ninh Tổ Quốc.
            </p>
          </div>

          {minister && (
            <div className="dx-card dx-card--pad home-minister" data-aos="fade-up" style={{ padding: '2.5rem' }}>
              <div className="row g-4 align-items-center">
                <div className="col-md-4">
                  <div className="hm-photo">
                    {/* eslint-disable-next-line @next/next/no-img-element */}
                    {minister.avatar && <img src={minister.avatar} alt={minister.full_name} />}
                    <span className="hm-rank">{minister.rank}</span>
                  </div>
                </div>
                <div className="col-md-8">
                  <span className="dx-kicker"><span className="dot" /> Bộ trưởng đương nhiệm</span>
                  <h3 className="hm-name">{minister.full_name}</h3>
                  <p className="hm-pos">{minister.position}</p>
                  <dl className="hm-meta">
                    <div><dt>Năm sinh</dt><dd>{minister.year_of_birth}</dd></div>
                    <div><dt>Dân tộc</dt><dd>{minister.ethnicity}</dd></div>
                    <div style={{ gridColumn: 'span 2' }}><dt>Quê quán</dt><dd>{minister.hometown}</dd></div>
                  </dl>
                </div>
              </div>
            </div>
          )}

          <div className="row g-4 mt-2">
            {deputyMinisters.map((leader, i) => (
              <div className="col-sm-6 col-lg-4" key={leader.id}>
                <div className="dx-card home-dep-card" data-aos="fade-up" data-aos-delay={(i % 3) * 80}>
                  <div className="hdc-photo">
                    {/* eslint-disable-next-line @next/next/no-img-element */}
                    {leader.avatar && <img src={leader.avatar} alt={leader.full_name} />}
                    <span className="hdc-rank">{leader.rank}</span>
                  </div>
                  <div className="hdc-body">
                    <h4>{leader.full_name}</h4>
                    <p>{leader.position}</p>
                    <dl>
                      <div><dt>Sinh năm</dt><dd>{leader.year_of_birth}</dd></div>
                      <div><dt>Quê quán</dt><dd>{excerpt(leader.hometown, 30)}</dd></div>
                    </dl>
                  </div>
                </div>
              </div>
            ))}
          </div>

          <div className="text-center mt-5" data-aos="fade-up">
            <Link href="/gioi-thieu" className="dx-btn dx-btn-ghost">
              Xem chi tiết tổ chức <i className="fa-solid fa-arrow-right" />
            </Link>
          </div>
        </div>
      </section>

      {/* ============== 4. DỊCH VỤ CÔNG ============== */}
      <section className="dx-section">
        <div className="dx-container">
          <div className="dx-head">
            <span className="dx-kicker"><span className="dot" /> Dịch vụ công</span>
            <h2 className="dx-title">Trực tuyến <span className="grad">24/7</span></h2>
            <p className="dx-lead">
              Thủ tục hành chính được số hoá toàn diện. Đăng ký, tra cứu, nộp hồ sơ ở mọi nơi mọi lúc.
            </p>
          </div>

          <div className="row g-4">
            {services.slice(0, 6).map((service, i) => {
              const [from, to] = SERVICE_PALETTES[i % SERVICE_PALETTES.length];
              return (
                <div className="col-md-6 col-lg-4" key={service.id}>
                  <a
                    className="dx-card home-svc-card"
                    href={service.url || '#'}
                    {...(service.url ? { target: '_blank', rel: 'noopener' } : {})}
                    data-aos="fade-up"
                    data-aos-delay={(i % 3) * 80}
                  >
                    <div className="hsc-ico" style={{ background: `linear-gradient(135deg, ${from}, ${to})` }}>
                      <i className={`fa-solid fa-${service.icon || 'bolt'}`} />
                    </div>
                    <h4>{service.name}</h4>
                    <p>{excerpt(service.description, 110)}</p>
                    <span className="hsc-link">Truy cập <i className="fa-solid fa-arrow-right" /></span>
                  </a>
                </div>
              );
            })}
          </div>

          <div className="text-center mt-5" data-aos="fade-up">
            <Link href="/dich-vu-cong" className="dx-btn dx-btn-ghost">
              Xem tất cả dịch vụ <i className="fa-solid fa-arrow-right" />
            </Link>
          </div>
        </div>
      </section>

      {/* ============== 5. ĐƠN VỊ ============== */}
      <section className="dx-section">
        <div className="dx-container">
          <div className="dx-head">
            <span className="dx-kicker"><span className="dot" /> Cơ cấu</span>
            <h2 className="dx-title">Các đơn vị <span className="grad">trực thuộc</span></h2>
            <p className="dx-lead">
              Bộ Công an gồm các Cục, Vụ chuyên trách thực hiện chức năng quản lý nhà nước về an ninh, trật tự.
            </p>
          </div>

          <div className="row g-3">
            {departments.slice(0, 12).map((dept, i) => (
              <div className="col-md-6 col-lg-3" key={dept.id}>
                <Link
                  href="/don-vi"
                  className="dx-card home-dept-cell"
                  data-aos="zoom-in"
                  data-aos-delay={(i % 4) * 50}
                >
                  <div className="hdt-ico"><i className={`fa-solid fa-${dept.icon || 'shield-halved'}`} /></div>
                  <div className="min-w-0">
                    {dept.short_name && <span className="hdt-code">{dept.short_name}</span>}
                    <div className="hdt-name">{excerpt(dept.name, 48)}</div>
                  </div>
                </Link>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* ============== 6. ĐƯỜNG DÂY NÓNG ============== */}
      <section className="dx-section">
        <div className="dx-container">
          <div className="dx-head">
            <span className="dx-kicker"><span className="dot" /> Khẩn cấp</span>
            <h2 className="dx-title">Đường dây <span className="grad">nóng 24/7</span></h2>
          </div>

          <div className="row g-3">
            {hotlines.slice(0, 5).map((hotline, i) => (
              <div className="col-md-6 col-lg" key={hotline.id}>
                <a
                  href={`tel:${hotline.phone}`}
                  className="dx-card home-hot-card"
                  data-aos="fade-up"
                  data-aos-delay={(i % 5) * 60}
                >
                  <div className="hhc-ico"><i className={`fa-solid fa-${hotline.icon || 'phone'}`} /></div>
                  <div className="hhc-num">{hotline.phone}</div>
                  <h4>{hotline.name}</h4>
                </a>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* ============== 7. CTA ============== */}
      <section className="dx-section">
        <div className="dx-container-narrow">
          <div className="dx-card dx-card--pad text-center" style={{ padding: '4rem 2rem' }} data-aos="fade-up">
            <h2 className="dx-title" style={{ fontSize: 'clamp(1.8rem, 4vw, 2.6rem)' }}>
              Vì cuộc sống <span className="grad">bình yên</span><br />của Nhân Dân.
            </h2>
            <p className="dx-lead">
              Đường dây nóng phục vụ Nhân dân 24/7. Mọi phản ánh, kiến nghị xin gửi qua kênh chính thức của Bộ Công an.
            </p>
            <div className="d-flex justify-content-center gap-3 flex-wrap mt-4">
              <Link href="/lien-he" className="dx-btn dx-btn-primary">
                <i className="fa-solid fa-paper-plane" /> Gửi phản ánh
              </Link>
              <button
                type="button"
                className="dx-btn dx-btn-ghost"
                data-bs-toggle="modal"
                data-bs-target="#newsletterModal"
              >
                <i className="fa-solid fa-envelope-open-text" /> Đăng ký nhận tin
              </button>
            </div>
          </div>
        </div>
      </section>

      <HomeModals crimeCategories={crimeMeta.categories || {}} />
    </>
  );
}
