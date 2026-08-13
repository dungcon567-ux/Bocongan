const WEEKDAYS = [
  'Chủ nhật', 'Thứ hai', 'Thứ ba', 'Thứ tư', 'Thứ năm', 'Thứ sáu', 'Thứ bảy',
];

export function formatNumber(value) {
  return Number(value || 0).toLocaleString('vi-VN');
}

function pad(n) {
  return String(n).padStart(2, '0');
}

/** 25/12/2026 */
export function formatDate(value) {
  if (!value) return '';
  const d = new Date(value);
  if (Number.isNaN(d.getTime())) return '';
  return `${pad(d.getDate())}/${pad(d.getMonth() + 1)}/${d.getFullYear()}`;
}

/** 25/12/2026 14:30 */
export function formatDateTime(value) {
  if (!value) return '';
  const d = new Date(value);
  if (Number.isNaN(d.getTime())) return '';
  return `${formatDate(value)} ${pad(d.getHours())}:${pad(d.getMinutes())}`;
}

/** Thứ năm, 25/12/2026 — dùng cho dải thông tin trên header */
export function formatLongDate(value) {
  const d = value ? new Date(value) : new Date();
  if (Number.isNaN(d.getTime())) return '';
  return `${WEEKDAYS[d.getDay()]}, ${formatDate(d)}`;
}

/** "Thứ năm, 25/12/2026 · 14:30" theo giờ Việt Nam. */
export function formatLongDateTime(value) {
  if (!value) return '';
  const d = new Date(value);
  if (Number.isNaN(d.getTime())) return '';

  const parts = new Intl.DateTimeFormat('en-GB', {
    timeZone: 'Asia/Ho_Chi_Minh',
    hour: '2-digit',
    minute: '2-digit',
    hour12: false,
  }).formatToParts(d);

  const get = (type) => parts.find((p) => p.type === type)?.value ?? '';
  return `${vnTodayLabel(d)} · ${get('hour')}:${get('minute')}`;
}

/**
 * "3 giờ trước" — tương đương diffForHumans() của Carbon.
 *
 * Chỉ gọi trong Server Component: nếu chạy cả hai phía, mốc "bây giờ" khác nhau
 * sẽ gây lệch hydration.
 */
export function timeAgo(value) {
  if (!value) return '';
  const d = new Date(value);
  if (Number.isNaN(d.getTime())) return '';

  const seconds = Math.round((Date.now() - d.getTime()) / 1000);
  const future = seconds < 0;
  const abs = Math.abs(seconds);

  const units = [
    [60, 'giây'],
    [3600, 'phút', 60],
    [86400, 'giờ', 3600],
    [604800, 'ngày', 86400],
    [2592000, 'tuần', 604800],
    [31536000, 'tháng', 2592000],
  ];

  let label = `${Math.floor(abs / 31536000)} năm`;

  for (const [limit, unit, divisor] of units) {
    if (abs < limit) {
      label = divisor ? `${Math.floor(abs / divisor)} ${unit}` : `${abs} ${unit}`;
      break;
    }
  }

  return future ? `${label} nữa` : `${label} trước`;
}

/** Định dạng ngày ISO cho thẻ <time datetime="…"> */
export function isoDate(value) {
  if (!value) return undefined;
  const d = new Date(value);
  return Number.isNaN(d.getTime()) ? undefined : d.toISOString();
}

/**
 * "Thứ năm, 25/12/2026" theo giờ Việt Nam.
 *
 * Luôn tính ở múi giờ Asia/Ho_Chi_Minh để chuỗi render trên máy chủ khớp
 * tuyệt đối với phía trình duyệt (tránh lệch hydration khi server ở múi khác).
 */
export function vnTodayLabel(date = new Date()) {
  const parts = new Intl.DateTimeFormat('en-GB', {
    timeZone: 'Asia/Ho_Chi_Minh',
    weekday: 'short',
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
  }).formatToParts(date);

  const get = (type) => parts.find((p) => p.type === type)?.value ?? '';
  const weekdayIndex = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].indexOf(get('weekday'));

  return `${WEEKDAYS[weekdayIndex < 0 ? 0 : weekdayIndex]}, ${get('day')}/${get('month')}/${get('year')}`;
}

export function excerpt(text, length = 160) {
  if (!text) return '';
  const clean = String(text).replace(/<[^>]*>/g, '').replace(/\s+/g, ' ').trim();
  return clean.length > length ? `${clean.slice(0, length).trimEnd()}…` : clean;
}
