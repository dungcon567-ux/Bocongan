import Link from 'next/link';
import { notFound } from 'next/navigation';
import '@/styles/pages/posts-show.css';
import ShareButtons from '@/components/ShareButtons';
import TrackView from '@/components/TrackView';
import { apiGetOrNull, SITE_URL } from '@/lib/api';
import { formatLongDateTime, formatNumber, isoDate, timeAgo, excerpt } from '@/lib/format';

export const revalidate = 60;

async function getPost(slug) {
  return apiGetOrNull(`/posts/${encodeURIComponent(slug)}`, {}, { revalidate: 60 });
}

export async function generateMetadata({ params }) {
  const { slug } = await params;
  const data = await getPost(slug);

  if (!data) return { title: 'Không tìm thấy bài viết' };

  const { post } = data;
  const description = excerpt(post.excerpt || post.content, 200);

  return {
    title: post.title,
    description,
    alternates: { canonical: `/tin-tuc/${slug}` },
    openGraph: {
      type: 'article',
      title: post.title,
      description,
      url: `${SITE_URL}/tin-tuc/${slug}`,
      publishedTime: post.published_at || undefined,
      modifiedTime: post.updated_at || undefined,
      images: post.thumbnail ? [post.thumbnail] : undefined,
    },
    twitter: {
      card: 'summary_large_image',
      title: post.title,
      description,
      images: post.thumbnail ? [post.thumbnail] : undefined,
    },
  };
}

export default async function PostDetailPage({ params }) {
  const { slug } = await params;
  const data = await getPost(slug);
  if (!data) notFound();

  const { post, related = [], latest = [] } = data;

  const articleLd = {
    '@context': 'https://schema.org',
    '@type': 'NewsArticle',
    headline: post.title,
    description: excerpt(post.excerpt || post.content, 200),
    image: post.thumbnail ? [post.thumbnail] : undefined,
    datePublished: post.published_at || undefined,
    dateModified: post.updated_at || post.published_at || undefined,
    author: { '@type': 'Organization', name: post.author || 'Bộ Công an Việt Nam' },
    publisher: {
      '@type': 'GovernmentOrganization',
      name: 'Bộ Công an Việt Nam',
      logo: { '@type': 'ImageObject', url: `${SITE_URL}/images/emblem/cand-emblem.svg` },
    },
    mainEntityOfPage: `${SITE_URL}/tin-tuc/${slug}`,
    articleSection: post.category?.name,
  };

  return (
    <>
      <script
        type="application/ld+json"
        dangerouslySetInnerHTML={{ __html: JSON.stringify(articleLd) }}
      />
      <TrackView path={`/posts/${encodeURIComponent(slug)}`} />

      <section className="dx-section" style={{ paddingTop: '5rem', paddingBottom: 0 }}>
        <div className="dx-container">
          <div className="dx-crumb">
            <Link href="/"><i className="fa-solid fa-house me-1" />Trang chủ</Link>
            <i className="fa-solid fa-chevron-right sep" />
            <Link href="/tin-tuc">Tin tức</Link>
            {post.category && (
              <>
                <i className="fa-solid fa-chevron-right sep" />
                <Link href={`/chuyen-muc/${post.category.slug}`}>{post.category.name}</Link>
              </>
            )}
          </div>
        </div>
      </section>

      <section className="dx-section" style={{ paddingTop: '1.5rem' }}>
        <div className="dx-container">
          <div className="row g-5">
            <article className="col-lg-8">
              <div className="article-head" data-aos="fade-up">
                <span className="dx-kicker"><span className="dot" /> {post.category?.name}</span>
                <h1 className="dx-title" style={{ fontSize: 'clamp(1.9rem, 4vw, 3rem)' }}>{post.title}</h1>
                <div className="article-meta">
                  {post.author && <span><i className="fa-regular fa-user" /> {post.author}</span>}
                  <span>
                    <i className="fa-regular fa-clock" />{' '}
                    <time dateTime={isoDate(post.published_at)}>{formatLongDateTime(post.published_at)}</time>
                  </span>
                  <span><i className="fa-regular fa-eye" /> {formatNumber(post.views)} lượt</span>
                </div>
              </div>

              <div className="article-hero" data-aos="fade-up">
                {post.thumbnail ? (
                  <>
                    {/* eslint-disable-next-line @next/next/no-img-element */}
                    <img src={post.thumbnail} alt={post.title} />
                    <div className="ah-glow" />
                  </>
                ) : (
                  <div
                    className="ah-fallback"
                    style={{ background: `linear-gradient(135deg, ${post.category?.color || '#a8071a'}, #0d1929)` }}
                  >
                    <i className={`fa-solid fa-${post.category?.icon || 'newspaper'}`} />
                  </div>
                )}
              </div>

              {post.excerpt && (
                <div className="article-excerpt" data-aos="fade-up">
                  <i className="fa-solid fa-quote-left" />
                  <p>{post.excerpt}</p>
                </div>
              )}

              <div
                className="prose-vn article-body"
                data-aos="fade-up"
                dangerouslySetInnerHTML={{ __html: post.content || '' }}
              />

              <ShareButtons title={post.title} />

              {related.length > 0 && (
                <div className="article-related" data-aos="fade-up">
                  <h3 className="section-h"><span className="bar" /> Bài viết liên quan</h3>
                  <div className="related-grid">
                    {related.map((r) => (
                      <Link key={r.id} href={`/tin-tuc/${r.slug}`} className="related-card">
                        <div className="rc-thumb">
                          {r.thumbnail ? (
                            // eslint-disable-next-line @next/next/no-img-element
                            <img src={r.thumbnail} alt={r.title} loading="lazy" />
                          ) : (
                            <div
                              className="rc-fallback"
                              style={{ background: `linear-gradient(135deg, ${r.category?.color || '#a8071a'}, #0d1929)` }}
                            >
                              <i className={`fa-solid fa-${r.category?.icon || 'newspaper'}`} />
                            </div>
                          )}
                        </div>
                        <div className="rc-body">
                          <span className="rc-cat">{r.category?.name}</span>
                          <h4>{r.title}</h4>
                          <div className="rc-meta"><i className="fa-regular fa-clock" /> {timeAgo(r.published_at)}</div>
                        </div>
                      </Link>
                    ))}
                  </div>
                </div>
              )}
            </article>

            <aside className="col-lg-4">
              <div className="dx-card dx-card--pad article-aside" data-aos="fade-up">
                <h3 className="aside-h"><i className="fa-solid fa-fire" /> Tin mới nhất</h3>
                <ol className="latest-list">
                  {latest.map((p, i) => (
                    <li key={p.id}>
                      <Link href={`/tin-tuc/${p.slug}`}>
                        <span className="latest-num">{String(i + 1).padStart(2, '0')}</span>
                        <div className="min-w-0">
                          <h4>{p.title}</h4>
                          <div className="latest-meta"><i className="fa-regular fa-clock" /> {timeAgo(p.published_at)}</div>
                        </div>
                      </Link>
                    </li>
                  ))}
                </ol>
              </div>
            </aside>
          </div>
        </div>
      </section>
    </>
  );
}
