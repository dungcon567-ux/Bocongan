import Link from 'next/link';
import { notFound } from 'next/navigation';
import '@/styles/pages/documents-show.css';
import TrackView from '@/components/TrackView';
import { apiGetOrNull } from '@/lib/api';
import { formatDate } from '@/lib/format';

export const revalidate = 60;

async function getDocument(id) {
  return apiGetOrNull(`/documents/${encodeURIComponent(id)}`, {}, { revalidate: 60 });
}

export async function generateMetadata({ params }) {
  const { id } = await params;
  const data = await getDocument(id);

  if (!data) return { title: 'Không tìm thấy văn bản' };

  const { document } = data;

  return {
    title: `${document.number} — ${document.title}`,
    description: document.summary || undefined,
    alternates: { canonical: `/van-ban/${id}` },
  };
}

export default async function DocumentDetailPage({ params }) {
  const { id } = await params;
  const data = await getDocument(id);
  if (!data) notFound();

  const { document, related = [] } = data;

  return (
    <>
      {/* Bản Blade cũ cộng lượt tải ngay khi mở trang — giữ nguyên hành vi đó. */}
      <TrackView path={`/documents/${encodeURIComponent(id)}`} />

      <section className="dx-section" style={{ paddingTop: '5rem', paddingBottom: '1.5rem' }}>
        <div className="dx-container">
          <div className="dx-crumb">
            <Link href="/"><i className="fa-solid fa-house me-1" />Trang chủ</Link>
            <i className="fa-solid fa-chevron-right sep" />
            <Link href="/van-ban">Văn bản</Link>
            <i className="fa-solid fa-chevron-right sep" />
            <span
              className="dx-grad"
              style={{ fontWeight: 700, fontFamily: "'JetBrains Mono', monospace", fontSize: 12 }}
            >
              {document.number}
            </span>
          </div>
        </div>
      </section>

      <section className="dx-section" style={{ paddingTop: '1rem' }}>
        <div className="dx-container">
          <div className="row g-4">
            <article className="col-lg-8">
              <div className="dx-card dx-card--pad" style={{ padding: '2.5rem' }} data-aos="fade-up">
                <div className="doc-badges">
                  <span className="badge-type">{document.type_label}</span>
                  <span className={`badge-st badge-st-${document.status_badge}`}>{document.status_label}</span>
                  {document.is_featured && (
                    <span className="badge-feat"><i className="fa-solid fa-star" /> Nổi bật</span>
                  )}
                </div>

                <div className="doc-number">{document.number}</div>
                <h1 className="doc-h1">{document.title}</h1>

                <dl className="doc-meta-grid">
                  <div><dt>Loại văn bản</dt><dd>{document.type_label}</dd></div>
                  <div><dt>Cơ quan BH</dt><dd>{document.issuer || '—'}</dd></div>
                  <div><dt>Ngày ban hành</dt><dd>{formatDate(document.issued_date) || '—'}</dd></div>
                  <div><dt>Ngày hiệu lực</dt><dd>{formatDate(document.effective_date) || '—'}</dd></div>
                  {document.field && (
                    <div style={{ gridColumn: 'span 2' }}><dt>Lĩnh vực</dt><dd>{document.field}</dd></div>
                  )}
                </dl>

                {document.summary && (
                  <div className="doc-summary">
                    <h3>Trích yếu</h3>
                    <p>{document.summary}</p>
                  </div>
                )}

                {document.file_url && (
                  <div className="doc-download">
                    <a href={document.file_url} target="_blank" rel="noopener" className="dx-btn dx-btn-primary">
                      <i className="fa-solid fa-file-pdf" /> Tải xuống văn bản (PDF)
                    </a>
                  </div>
                )}
              </div>
            </article>

            <aside className="col-lg-4">
              <div className="dx-card dx-card--pad" style={{ position: 'sticky', top: '7rem' }} data-aos="fade-up" data-aos-delay="100">
                <h3 className="aside-h"><i className="fa-solid fa-list" /> Văn bản liên quan</h3>
                <ul className="rel-doc-list">
                  {related.length > 0 ? (
                    related.map((r) => (
                      <li key={r.id}>
                        <Link href={`/van-ban/${r.id}`}>
                          <div className="rdl-num">{r.number}</div>
                          <div className="rdl-title">{r.title}</div>
                          <div className="rdl-date">{formatDate(r.issued_date)}</div>
                        </Link>
                      </li>
                    ))
                  ) : (
                    <li className="rdl-empty">Không có văn bản liên quan.</li>
                  )}
                </ul>
              </div>
            </aside>
          </div>
        </div>
      </section>
    </>
  );
}
