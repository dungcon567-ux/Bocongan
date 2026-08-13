import Link from 'next/link';
import '@/styles/pages/documents-index.css';
import DocumentFilter from '@/components/documents/DocumentFilter';
import Pagination from '@/components/Pagination';
import { apiGet } from '@/lib/api';
import { formatDate, formatNumber } from '@/lib/format';

export const revalidate = 60;

export const metadata = {
  title: 'Văn bản pháp luật',
  description: 'Hệ thống văn bản chỉ đạo điều hành, văn bản pháp luật của Bộ Công an Việt Nam',
  alternates: { canonical: '/van-ban' },
};

export default async function DocumentsPage({ searchParams }) {
  const params = await searchParams;
  const query = {
    s: params?.s || '',
    type: params?.type || '',
    status: params?.status || '',
    year: params?.year || '',
  };
  const page = Number(params?.page || 1);
  const hasFilter = Object.values(query).some(Boolean);

  const data = await apiGet('/documents', { ...query, page }, { revalidate: 60 });

  const items = data.documents?.data || [];
  const meta = data.documents?.meta || {};
  const featured = data.featured || [];

  return (
    <>
      <section className="dx-section" style={{ paddingTop: '5rem', paddingBottom: '2.5rem' }}>
        <div className="dx-container">
          <div className="dx-crumb">
            <Link href="/"><i className="fa-solid fa-house me-1" />Trang chủ</Link>
            <i className="fa-solid fa-chevron-right sep" />
            <span className="dx-grad" style={{ fontWeight: 700 }}>Văn bản pháp luật</span>
          </div>
          <div className="dx-head">
            <span className="dx-kicker"><span className="dot" /> Văn bản chỉ đạo điều hành</span>
            <h1 className="dx-title">Văn bản <span className="grad">pháp luật</span></h1>
            <p className="dx-lead">
              Cơ sở dữ liệu văn bản quy phạm pháp luật, chỉ đạo điều hành của Bộ Công an.
            </p>
          </div>
        </div>
      </section>

      <section className="dx-section" style={{ paddingTop: 0, paddingBottom: '2rem' }}>
        <div className="dx-container">
          <DocumentFilter
            types={data.types || {}}
            statuses={data.statuses || {}}
            years={data.years || []}
            initial={query}
          />
        </div>
      </section>

      {featured.length > 0 && !hasFilter && (
        <section className="dx-section" style={{ paddingTop: '1rem' }}>
          <div className="dx-container">
            <h2 className="dx-title text-center" style={{ fontSize: 'clamp(1.5rem, 3vw, 2rem)', marginBottom: '2rem' }}>
              Văn bản <span className="grad">nổi bật</span>
            </h2>
            <div className="doc-feat-grid">
              {featured.map((d, i) => (
                <Link
                  key={d.id}
                  href={`/van-ban/${d.id}`}
                  className="doc-feat-card"
                  data-aos="fade-up"
                  data-aos-delay={(i % 4) * 70}
                >
                  <div className="dfc-head">
                    <span className="dfc-type">{d.type_label}</span>
                    <i className="fa-solid fa-file-pdf dfc-pdf" />
                  </div>
                  <div className="dfc-num">{d.number}</div>
                  <h3>{d.title}</h3>
                  <div className="dfc-foot">
                    <i className="fa-regular fa-calendar" /> {formatDate(d.issued_date)}
                    {d.effective_date && (
                      <>
                        <span className="sep">·</span> HL: {formatDate(d.effective_date)}
                      </>
                    )}
                  </div>
                </Link>
              ))}
            </div>
          </div>
        </section>
      )}

      <section className="dx-section" style={{ paddingTop: '1rem' }}>
        <div className="dx-container">
          <div className="dx-card" style={{ overflow: 'hidden' }}>
            <div className="doc-list-head">
              <h2><i className="fa-solid fa-folder-open" /> {formatNumber(meta.total)} văn bản</h2>
              <a href="/feed" className="rss-link"><i className="fa-solid fa-rss" /> RSS Feed</a>
            </div>

            {/* Bảng cho màn hình lớn */}
            <div className="d-none d-md-block doc-table-wrap">
              <table className="doc-table">
                <thead>
                  <tr>
                    <th>Số hiệu</th>
                    <th>Loại</th>
                    <th>Trích yếu</th>
                    <th className="text-center">Ngày BH</th>
                    <th className="text-center">Hiệu lực</th>
                    <th className="text-center">Trạng thái</th>
                  </tr>
                </thead>
                <tbody>
                  {items.length > 0 ? (
                    items.map((d) => (
                      <tr key={d.id}>
                        <td className="num">{d.number}</td>
                        <td><span className="badge-type">{d.type_label}</span></td>
                        <td>
                          <Link href={`/van-ban/${d.id}`} className="doc-title-link">{d.title}</Link>
                          {d.field && <div className="doc-field">Lĩnh vực: {d.field}</div>}
                        </td>
                        <td className="text-center muted">{formatDate(d.issued_date) || '—'}</td>
                        <td className="text-center muted">{formatDate(d.effective_date) || '—'}</td>
                        <td className="text-center">
                          <span className={`badge-st badge-st-${d.status_badge}`}>{d.status_label}</span>
                        </td>
                      </tr>
                    ))
                  ) : (
                    <tr>
                      <td colSpan={6} className="empty-row">
                        <i className="fa-regular fa-folder-open" />
                        <p>Không tìm thấy văn bản phù hợp.</p>
                      </td>
                    </tr>
                  )}
                </tbody>
              </table>
            </div>

            {/* Thẻ cho di động */}
            <div className="d-md-none doc-mobile">
              {items.length > 0 ? (
                items.map((d) => (
                  <Link key={d.id} href={`/van-ban/${d.id}`} className="doc-mobile-item">
                    <div className="dmi-head">
                      <span className="num">{d.number}</span>
                      <span className={`badge-st badge-st-${d.status_badge}`}>{d.status_label}</span>
                    </div>
                    <span className="badge-type">{d.type_label}</span>
                    <h3>{d.title}</h3>
                    <div className="dmi-meta">
                      {d.issued_date && <span><i className="fa-regular fa-calendar" /> {formatDate(d.issued_date)}</span>}
                      {d.field && <span className="truncate">· {d.field}</span>}
                    </div>
                  </Link>
                ))
              ) : (
                <div className="empty-mobile">
                  <i className="fa-regular fa-folder-open" />
                  <p>Không tìm thấy văn bản phù hợp.</p>
                </div>
              )}
            </div>

            <div className="doc-pagination pagination-pro">
              <Pagination meta={meta} basePath="/van-ban" query={query} />
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
