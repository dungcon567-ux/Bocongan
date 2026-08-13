import Link from 'next/link';
import '@/styles/pages/posts-index.css';
import Pagination from '@/components/Pagination';
import SidebarSearch from '@/components/SidebarSearch';
import { apiGet } from '@/lib/api';
import { excerpt, formatNumber, timeAgo } from '@/lib/format';

export const revalidate = 60;

export const metadata = {
  title: 'Tin tức',
  description:
    'Tất cả hoạt động chỉ đạo, điều hành, sự kiện quan trọng của Bộ Công an được cập nhật liên tục.',
  alternates: { canonical: '/tin-tuc' },
};

export default async function PostsPage({ searchParams }) {
  const params = await searchParams;
  const page = Number(params?.page || 1);

  const { posts, featured = [], categories = [] } = await apiGet('/posts', { page }, { revalidate: 60 });
  const items = posts?.data || [];
  const meta = posts?.meta || {};

  return (
    <>
      {/* ============== ĐẦU TRANG ============== */}
      <section className="dx-section dx-section--narrow" style={{ paddingTop: '5rem', paddingBottom: '2rem' }}>
        <div className="dx-container">
          <div className="dx-crumb">
            <Link href="/"><i className="fa-solid fa-house me-1" />Trang chủ</Link>
            <i className="fa-solid fa-chevron-right sep" />
            <span className="dx-grad" style={{ fontWeight: 700 }}>Tin tức</span>
          </div>
          <div className="dx-head dx-head--left">
            <span className="dx-kicker"><span className="dot" /> Cập nhật mới nhất</span>
            <h1 className="dx-title">Tin tức <span className="grad">&amp; Sự kiện</span></h1>
            <p className="dx-lead">
              Tất cả hoạt động chỉ đạo, điều hành, sự kiện quan trọng của Bộ Công an được cập nhật liên tục.
            </p>
          </div>
        </div>
      </section>

      {/* ============== NỔI BẬT ============== */}
      {featured.length > 0 && (
        <section className="dx-section dx-section--narrow" style={{ paddingTop: 0 }}>
          <div className="dx-container">
            <div className="d-flex align-items-end justify-content-between mb-4">
              <h2
                className="dx-title"
                style={{ fontSize: '1.5rem', margin: 0, display: 'inline-flex', alignItems: 'center', gap: '.75rem' }}
              >
                <span
                  style={{
                    width: 4,
                    height: 24,
                    background: 'linear-gradient(180deg, var(--d-red), var(--d-gold))',
                    display: 'inline-block',
                  }}
                />
                Nổi bật
              </h2>
            </div>

            <div className="bento-feat">
              {featured.map((post, i) => (
                <Link
                  key={post.id}
                  href={`/tin-tuc/${post.slug}`}
                  className={`bf-cell${i === 0 ? ' bf-hero' : ''}`}
                  data-aos="fade-up"
                  data-aos-delay={i * 80}
                >
                  {post.thumbnail ? (
                    // eslint-disable-next-line @next/next/no-img-element
                    <img src={post.thumbnail} alt={post.title} loading="lazy" />
                  ) : (
                    <div
                      className="bf-fallback"
                      style={{ background: `linear-gradient(135deg, ${post.category?.color || '#a8071a'}, #0d1929)` }}
                    >
                      <i className={`fa-solid fa-${post.category?.icon || 'newspaper'}`} />
                    </div>
                  )}

                  <div className="bf-overlay">
                    <span className="bf-tag"><i className="fa-solid fa-fire" /> {post.category?.name}</span>
                    <h3 className="bf-title">{post.title}</h3>
                    {i === 0 && post.excerpt && <p className="bf-excerpt">{excerpt(post.excerpt, 140)}</p>}
                    <div className="bf-meta">
                      <span><i className="fa-regular fa-clock" /> {timeAgo(post.published_at)}</span>
                      <span><i className="fa-regular fa-eye" /> {formatNumber(post.views)}</span>
                    </div>
                  </div>
                </Link>
              ))}
            </div>
          </div>
        </section>
      )}

      {/* ============== DANH SÁCH + SIDEBAR ============== */}
      <section className="dx-section" style={{ paddingTop: '2rem' }}>
        <div className="dx-container">
          <div className="row g-4">
            <div className="col-lg-8">
              <div className="d-flex align-items-end justify-content-between mb-4">
                <h2
                  className="dx-title"
                  style={{ fontSize: '1.5rem', margin: 0, display: 'inline-flex', alignItems: 'center', gap: '.75rem' }}
                >
                  <span
                    style={{
                      width: 4,
                      height: 24,
                      background: 'linear-gradient(180deg, var(--d-red), var(--d-gold))',
                      display: 'inline-block',
                    }}
                  />
                  Tất cả tin tức
                </h2>
                <span style={{ color: 'var(--d-text-mute)', fontSize: 13 }}>{formatNumber(meta.total)} bài</span>
              </div>

              {items.length > 0 ? (
                <div className="post-grid">
                  {items.map((post, i) => (
                    <Link
                      key={post.id}
                      href={`/tin-tuc/${post.slug}`}
                      className="dx-card post-tile"
                      data-aos="fade-up"
                      data-aos-delay={(i % 4) * 60}
                    >
                      <div className="pt-thumb">
                        {post.thumbnail ? (
                          // eslint-disable-next-line @next/next/no-img-element
                          <img src={post.thumbnail} alt={post.title} loading="lazy" />
                        ) : (
                          <div
                            className="pt-fallback"
                            style={{ background: `linear-gradient(135deg, ${post.category?.color || '#a8071a'}, #0d1929)` }}
                          >
                            <i className={`fa-solid fa-${post.category?.icon || 'newspaper'}`} />
                          </div>
                        )}
                        <span className="pt-cat" style={{ background: 'rgba(254,212,42,.92)', color: '#4a060e' }}>
                          {post.category?.name}
                        </span>
                      </div>

                      <div className="pt-body">
                        <h3 className="pt-title">{post.title}</h3>
                        {post.excerpt && <p className="pt-excerpt">{excerpt(post.excerpt, 110)}</p>}
                        <div className="pt-meta">
                          <span><i className="fa-regular fa-clock" /> {timeAgo(post.published_at)}</span>
                          <span><i className="fa-regular fa-eye" /> {formatNumber(post.views)}</span>
                        </div>
                      </div>
                    </Link>
                  ))}
                </div>
              ) : (
                <div className="dx-card dx-card--pad text-center" style={{ padding: '3rem' }}>
                  <i className="fa-solid fa-folder-open" style={{ fontSize: '2.5rem', color: 'var(--d-gold)', marginBottom: '1rem' }} />
                  <p style={{ color: 'var(--d-text-mute)', margin: 0 }}>Chưa có bài viết nào.</p>
                </div>
              )}

              <div className="mt-5 pagination-pro">
                <Pagination meta={meta} basePath="/tin-tuc" />
              </div>
            </div>

            <aside className="col-lg-4">
              <div className="dx-card dx-card--pad mb-4" data-aos="fade-up">
                <h3 className="aside-h"><i className="fa-solid fa-layer-group" /> Chuyên mục</h3>
                <ul className="cat-list">
                  {categories.map((c) => (
                    <li key={c.id}>
                      <Link href={`/chuyen-muc/${c.slug}`}>
                        <span className="cat-dot" style={{ background: c.color }} />
                        <span className="cat-name">{c.name}</span>
                        <span className="cat-count">{c.posts_count}</span>
                      </Link>
                    </li>
                  ))}
                </ul>
              </div>

              <div className="dx-card dx-card--pad" data-aos="fade-up" data-aos-delay="100">
                <h3 className="aside-h"><i className="fa-solid fa-magnifying-glass" /> Tìm kiếm</h3>
                <SidebarSearch />
              </div>
            </aside>
          </div>
        </div>
      </section>
    </>
  );
}
