import Link from 'next/link';
import { notFound } from 'next/navigation';
import '@/styles/pages/category-show.css';
import Pagination from '@/components/Pagination';
import { apiGetOrNull } from '@/lib/api';
import { excerpt, formatNumber, timeAgo } from '@/lib/format';

export const revalidate = 60;

async function getCategory(slug, page) {
  return apiGetOrNull(`/categories/${encodeURIComponent(slug)}`, { page }, { revalidate: 60 });
}

export async function generateMetadata({ params }) {
  const { slug } = await params;
  const data = await getCategory(slug, 1);

  if (!data) return { title: 'Không tìm thấy chuyên mục' };

  return {
    title: data.category.name,
    description: data.category.description || undefined,
    alternates: { canonical: `/chuyen-muc/${slug}` },
  };
}

export default async function CategoryPage({ params, searchParams }) {
  const { slug } = await params;
  const query = await searchParams;
  const page = Number(query?.page || 1);

  const data = await getCategory(slug, page);
  if (!data) notFound();

  const { category, posts, other_categories: otherCategories = [] } = data;
  const items = posts?.data || [];
  const meta = posts?.meta || {};

  return (
    <>
      <section className="dx-section" style={{ paddingTop: '5rem', paddingBottom: '3rem' }}>
        <div className="dx-container">
          <div className="dx-crumb">
            <Link href="/"><i className="fa-solid fa-house me-1" />Trang chủ</Link>
            <i className="fa-solid fa-chevron-right sep" />
            <Link href="/tin-tuc">Tin tức</Link>
            <i className="fa-solid fa-chevron-right sep" />
            <span className="dx-grad" style={{ fontWeight: 700 }}>{category.name}</span>
          </div>

          <div className="cat-head">
            <div>
              <span className="dx-kicker"><span className="dot" /> Chuyên mục</span>
              <h1 className="dx-title">{category.name}</h1>
              {category.description && (
                <p className="dx-lead" style={{ marginLeft: 0 }}>{category.description}</p>
              )}
            </div>
            <div className="cat-ico" style={{ background: `linear-gradient(135deg, ${category.color}, #0d1929)` }}>
              <i className={`fa-solid fa-${category.icon || 'newspaper'}`} />
            </div>
          </div>
        </div>
      </section>

      <section className="dx-section" style={{ paddingTop: 0 }}>
        <div className="dx-container">
          <div className="row g-4">
            <div className="col-lg-8">
              <div className="d-flex align-items-end justify-content-between mb-4">
                <h2
                  className="dx-title"
                  style={{ fontSize: '1.4rem', margin: 0, display: 'inline-flex', alignItems: 'center', gap: '.75rem' }}
                >
                  <span
                    style={{
                      width: 4,
                      height: 22,
                      background: 'linear-gradient(180deg, var(--d-red), var(--d-gold))',
                      display: 'inline-block',
                    }}
                  />
                  Bài viết
                </h2>
                <span style={{ color: 'var(--d-text-mute)', fontSize: 13 }}>{formatNumber(meta.total)} bài</span>
              </div>

              {items.length > 0 ? (
                <div className="cat-posts">
                  {items.map((post, i) => (
                    <Link
                      key={post.id}
                      href={`/tin-tuc/${post.slug}`}
                      className="cat-post"
                      data-aos="fade-up"
                      data-aos-delay={(i % 4) * 60}
                    >
                      <div className="cp-thumb">
                        {post.thumbnail ? (
                          // eslint-disable-next-line @next/next/no-img-element
                          <img src={post.thumbnail} alt={post.title} loading="lazy" />
                        ) : (
                          <div
                            className="cp-fallback"
                            style={{ background: `linear-gradient(135deg, ${category.color}, #0d1929)` }}
                          >
                            <i className={`fa-solid fa-${category.icon || 'newspaper'}`} />
                          </div>
                        )}
                      </div>
                      <div className="cp-body">
                        <h3>{post.title}</h3>
                        {post.excerpt && <p>{excerpt(post.excerpt, 100)}</p>}
                        <div className="cp-meta">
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
                  <p style={{ color: 'var(--d-text-mute)', margin: 0 }}>Chưa có bài viết nào trong chuyên mục này.</p>
                </div>
              )}

              <div className="mt-5 pagination-pro">
                <Pagination meta={meta} basePath={`/chuyen-muc/${slug}`} />
              </div>
            </div>

            <aside className="col-lg-4">
              <div className="dx-card dx-card--pad" data-aos="fade-up">
                <h3 className="aside-h"><i className="fa-solid fa-layer-group" /> Chuyên mục khác</h3>
                <ul className="cat-list">
                  {otherCategories.map((c) => (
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
            </aside>
          </div>
        </div>
      </section>
    </>
  );
}
