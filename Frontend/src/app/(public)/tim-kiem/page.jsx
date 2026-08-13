import Link from 'next/link';
import '@/styles/pages/search.css';
import Pagination from '@/components/Pagination';
import SearchHero from '@/components/SearchHero';
import { apiGet } from '@/lib/api';
import { formatNumber, timeAgo } from '@/lib/format';

// Kết quả phụ thuộc từ khoá người dùng nhập nên không cache.
export const dynamic = 'force-dynamic';

export async function generateMetadata({ searchParams }) {
  const params = await searchParams;
  const q = (params?.q || '').trim();

  return {
    title: q ? `Tìm kiếm: ${q}` : 'Tìm kiếm',
    // Trang kết quả tìm kiếm không nên vào chỉ mục — tránh nội dung trùng lặp.
    robots: { index: false, follow: true },
  };
}

const BAR = (
  <span
    style={{
      width: 4,
      height: 22,
      background: 'linear-gradient(180deg, var(--d-red), var(--d-gold))',
      display: 'inline-block',
    }}
  />
);

export default async function SearchPage({ searchParams }) {
  const params = await searchParams;
  const q = (params?.q || '').trim();
  const page = Number(params?.page || 1);

  const data = q
    ? await apiGet('/search', { q, page }, { revalidate: false })
    : { posts: null, services: [], departments: [] };

  const posts = data.posts?.data || [];
  const postsMeta = data.posts?.meta || {};
  const services = data.services || [];
  const departments = data.departments || [];
  const empty = posts.length === 0 && services.length === 0 && departments.length === 0;

  return (
    <>
      <section className="dx-section" style={{ paddingTop: '5rem', paddingBottom: '2rem' }}>
        <div className="dx-container">
          <div className="dx-crumb">
            <Link href="/"><i className="fa-solid fa-house me-1" />Trang chủ</Link>
            <i className="fa-solid fa-chevron-right sep" />
            <span className="dx-grad" style={{ fontWeight: 700 }}>Tìm kiếm</span>
          </div>
          <div className="dx-head">
            <span className="dx-kicker"><span className="dot" /> Tra cứu thông tin</span>
            <h1 className="dx-title">
              {q ? <>Kết quả cho <span className="grad">&quot;{q}&quot;</span></> : <>Tìm kiếm <span className="grad">toàn cổng</span></>}
            </h1>
          </div>

          <SearchHero initialQuery={q} />
        </div>
      </section>

      {q === '' ? (
        <section className="dx-section">
          <div className="dx-container-narrow">
            <div className="dx-card dx-card--pad text-center" style={{ padding: '4rem 2rem' }} data-aos="zoom-in">
              <i className="fa-solid fa-keyboard" style={{ fontSize: '4rem', color: 'var(--d-gold)', marginBottom: '1.5rem', opacity: 0.6 }} />
              <h3 style={{ fontFamily: "'Plus Jakarta Sans', sans-serif", fontWeight: 700, color: '#fff', marginBottom: '.5rem' }}>
                Bắt đầu tìm kiếm
              </h3>
              <p style={{ color: 'var(--d-text-mute)', margin: 0 }}>
                Nhập từ khoá vào ô tìm kiếm để tra cứu tin tức, văn bản, dịch vụ công và đơn vị.
              </p>
            </div>
          </div>
        </section>
      ) : (
        <section className="dx-section">
          <div className="dx-container">
            <div className="d-flex align-items-center mb-4">
              <h2 className="dx-title" style={{ fontSize: '1.4rem', margin: 0, display: 'inline-flex', alignItems: 'center', gap: '.75rem' }}>
                {BAR}
                <i className="fa-solid fa-newspaper" style={{ color: 'var(--d-gold)', fontSize: '.9em' }} /> Bài viết
              </h2>
              <span style={{ color: 'var(--d-text-mute)', fontSize: 13, marginLeft: 'auto' }}>
                {formatNumber(postsMeta.total)} kết quả
              </span>
            </div>

            {posts.length > 0 ? (
              <>
                <div className="search-posts">
                  {posts.map((p, i) => (
                    <Link
                      key={p.id}
                      href={`/tin-tuc/${p.slug}`}
                      className="search-post"
                      data-aos="fade-up"
                      data-aos-delay={(i % 6) * 50}
                    >
                      <div className="sp-thumb">
                        {p.thumbnail ? (
                          // eslint-disable-next-line @next/next/no-img-element
                          <img src={p.thumbnail} alt={p.title} loading="lazy" />
                        ) : (
                          <div
                            className="sp-fallback"
                            style={{ background: `linear-gradient(135deg, ${p.category?.color || '#a8071a'}, #0d1929)` }}
                          >
                            <i className="fa-solid fa-newspaper" />
                          </div>
                        )}
                      </div>
                      <div className="sp-body">
                        <span className="sp-cat">{p.category?.name}</span>
                        <h3>{p.title}</h3>
                        <div className="sp-meta"><i className="fa-regular fa-clock" /> {timeAgo(p.published_at)}</div>
                      </div>
                    </Link>
                  ))}
                </div>
                <div className="mt-4 pagination-pro">
                  <Pagination meta={postsMeta} basePath="/tim-kiem" query={{ q }} />
                </div>
              </>
            ) : (
              <div className="dx-card dx-card--pad text-center" style={{ padding: '3rem' }}>
                <p style={{ color: 'var(--d-text-mute)', margin: 0 }}>Không có bài viết phù hợp.</p>
              </div>
            )}

            {services.length > 0 && (
              <div style={{ marginTop: '4rem' }}>
                <div className="d-flex align-items-center mb-4">
                  <h2 className="dx-title" style={{ fontSize: '1.4rem', margin: 0, display: 'inline-flex', alignItems: 'center', gap: '.75rem' }}>
                    {BAR}
                    <i className="fa-solid fa-bolt" style={{ color: 'var(--d-gold)', fontSize: '.9em' }} /> Dịch vụ công
                  </h2>
                  <span style={{ color: 'var(--d-text-mute)', fontSize: 13, marginLeft: 'auto' }}>
                    {services.length} kết quả
                  </span>
                </div>
                <div className="row g-3">
                  {services.map((svc) => (
                    <div className="col-md-6 col-lg-3" key={svc.id}>
                      <a
                        href={svc.url || '#'}
                        {...(svc.url ? { target: '_blank', rel: 'noopener' } : {})}
                        className="dx-card d-block p-3 text-decoration-none"
                      >
                        <div
                          style={{
                            width: 48,
                            height: 48,
                            display: 'grid',
                            placeItems: 'center',
                            background: 'linear-gradient(135deg,var(--d-red),var(--d-red-dark))',
                            color: 'var(--d-gold)',
                            borderRadius: 12,
                            fontSize: 18,
                            marginBottom: '.8rem',
                            boxShadow: '0 8px 18px -6px rgba(168,7,26,.4)',
                          }}
                        >
                          <i className={`fa-solid fa-${svc.icon || 'bolt'}`} />
                        </div>
                        <h4 style={{ fontFamily: "'Plus Jakarta Sans',sans-serif", fontWeight: 700, color: '#fff', fontSize: 14, margin: '0 0 .4rem', lineHeight: 1.3 }}>
                          {svc.name}
                        </h4>
                        <p style={{ color: 'var(--d-text-mute)', fontSize: 12, lineHeight: 1.5, margin: 0, display: '-webkit-box', WebkitLineClamp: 2, WebkitBoxOrient: 'vertical', overflow: 'hidden' }}>
                          {svc.description}
                        </p>
                      </a>
                    </div>
                  ))}
                </div>
              </div>
            )}

            {departments.length > 0 && (
              <div style={{ marginTop: '4rem' }}>
                <div className="d-flex align-items-center mb-4">
                  <h2 className="dx-title" style={{ fontSize: '1.4rem', margin: 0, display: 'inline-flex', alignItems: 'center', gap: '.75rem' }}>
                    {BAR}
                    <i className="fa-solid fa-sitemap" style={{ color: 'var(--d-gold)', fontSize: '.9em' }} /> Đơn vị
                  </h2>
                  <span style={{ color: 'var(--d-text-mute)', fontSize: 13, marginLeft: 'auto' }}>
                    {departments.length} kết quả
                  </span>
                </div>
                <div className="row g-3">
                  {departments.map((d) => (
                    <div className="col-md-6 col-lg-3" key={d.id}>
                      <div className="dx-card p-3 d-flex gap-3 align-items-start">
                        <div
                          style={{
                            width: 40,
                            height: 40,
                            display: 'grid',
                            placeItems: 'center',
                            background: 'linear-gradient(135deg,var(--d-red),var(--d-red-dark))',
                            color: 'var(--d-gold)',
                            borderRadius: 10,
                            fontSize: 14,
                            flexShrink: 0,
                          }}
                        >
                          <i className={`fa-solid fa-${d.icon || 'building-shield'}`} />
                        </div>
                        <div style={{ minWidth: 0 }}>
                          {d.short_name && (
                            <div style={{ fontSize: 10, color: 'var(--d-gold)', fontWeight: 700, letterSpacing: '.15em' }}>
                              {d.short_name}
                            </div>
                          )}
                          <div style={{ color: '#fff', fontSize: 12.5, fontWeight: 600, lineHeight: 1.3, marginTop: 2 }}>
                            {d.name}
                          </div>
                        </div>
                      </div>
                    </div>
                  ))}
                </div>
              </div>
            )}

            {empty && (
              <div className="dx-card dx-card--pad text-center" style={{ padding: '4rem 2rem' }} data-aos="zoom-in">
                <i className="fa-solid fa-face-frown" style={{ fontSize: '4rem', color: 'var(--d-line-hot)', marginBottom: '1.2rem' }} />
                <h3 style={{ fontFamily: "'Plus Jakarta Sans', sans-serif", fontWeight: 700, color: '#fff', marginBottom: '.5rem' }}>
                  Không tìm thấy kết quả
                </h3>
                <p style={{ color: 'var(--d-text-mute)', margin: 0 }}>Hãy thử từ khoá khác hoặc kiểm tra chính tả.</p>
              </div>
            )}
          </div>
        </section>
      )}
    </>
  );
}
