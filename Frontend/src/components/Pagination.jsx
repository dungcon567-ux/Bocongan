import Link from 'next/link';

/**
 * Phân trang khớp với CSS `.pagination-pro` của bản Blade:
 * trang hiện tại là <span aria-current="page"><span>…</span></span>.
 *
 * @param {object} meta      Khối `meta` của Laravel Resource (current_page, last_page).
 * @param {string} basePath  Đường dẫn gốc, ví dụ "/tin-tuc".
 * @param {object} query     Các tham số cần giữ lại khi chuyển trang.
 * @param {number} eachSide  Số trang hiển thị mỗi bên trang hiện tại.
 */
export default function Pagination({ meta, basePath, query = {}, eachSide = 1 }) {
  const current = Number(meta?.current_page || 1);
  const last = Number(meta?.last_page || 1);

  if (last <= 1) return null;

  const href = (page) => {
    const params = new URLSearchParams();
    Object.entries(query).forEach(([k, v]) => {
      if (v !== undefined && v !== null && v !== '') params.set(k, String(v));
    });
    if (page > 1) params.set('page', String(page));
    const qs = params.toString();
    return qs ? `${basePath}?${qs}` : basePath;
  };

  const pages = [];
  const from = Math.max(1, current - eachSide);
  const to = Math.min(last, current + eachSide);

  if (from > 1) {
    pages.push(1);
    if (from > 2) pages.push('…');
  }
  for (let p = from; p <= to; p++) pages.push(p);
  if (to < last) {
    if (to < last - 1) pages.push('…');
    pages.push(last);
  }

  return (
    <nav aria-label="Phân trang">
      {current > 1 ? (
        <Link href={href(current - 1)} rel="prev" aria-label="Trang trước">
          <i className="fa-solid fa-chevron-left" />
        </Link>
      ) : (
        <span aria-disabled="true"><i className="fa-solid fa-chevron-left" /></span>
      )}

      {pages.map((page, i) =>
        page === '…' ? (
          <span key={`gap-${i}`}>…</span>
        ) : page === current ? (
          <span key={page} aria-current="page"><span>{page}</span></span>
        ) : (
          <Link key={page} href={href(page)}>{page}</Link>
        )
      )}

      {current < last ? (
        <Link href={href(current + 1)} rel="next" aria-label="Trang sau">
          <i className="fa-solid fa-chevron-right" />
        </Link>
      ) : (
        <span aria-disabled="true"><i className="fa-solid fa-chevron-right" /></span>
      )}
    </nav>
  );
}
