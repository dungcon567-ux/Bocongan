'use client';

export default function AdminPagination({ meta, onChange }) {
  const current = Number(meta?.current_page || 1);
  const last = Number(meta?.last_page || 1);

  if (last <= 1) return null;

  const pages = [];
  const from = Math.max(1, current - 1);
  const to = Math.min(last, current + 1);

  if (from > 1) {
    pages.push(1);
    if (from > 2) pages.push('…');
  }
  for (let p = from; p <= to; p++) pages.push(p);
  if (to < last) {
    if (to < last - 1) pages.push('…');
    pages.push(last);
  }

  const btn = 'px-3 py-1.5 rounded-md border text-sm transition';

  return (
    <div className="p-4 border-t border-slate-100 flex flex-wrap items-center justify-center gap-1.5">
      <button
        type="button"
        className={`${btn} border-slate-200 text-slate-600 disabled:opacity-40`}
        onClick={() => onChange(current - 1)}
        disabled={current <= 1}
      >
        <i className="fa-solid fa-chevron-left" />
      </button>

      {pages.map((p, i) =>
        p === '…' ? (
          <span key={`gap-${i}`} className="px-2 text-slate-400">…</span>
        ) : (
          <button
            key={p}
            type="button"
            onClick={() => onChange(p)}
            className={
              p === current
                ? `${btn} text-white`
                : `${btn} border-slate-200 text-slate-600 hover:border-slate-400`
            }
            style={p === current ? { background: '#a8071a', borderColor: '#a8071a' } : undefined}
          >
            {p}
          </button>
        )
      )}

      <button
        type="button"
        className={`${btn} border-slate-200 text-slate-600 disabled:opacity-40`}
        onClick={() => onChange(current + 1)}
        disabled={current >= last}
      >
        <i className="fa-solid fa-chevron-right" />
      </button>
    </div>
  );
}
