export const BACKEND_URL = (
  process.env.NEXT_PUBLIC_BACKEND_URL || 'http://localhost:8000'
).replace(/\/$/, '');

export const SITE_URL = (
  process.env.NEXT_PUBLIC_SITE_URL || 'http://localhost:3000'
).replace(/\/$/, '');

export const API_BASE = `${BACKEND_URL}/api`;

/** Lỗi có kèm mã HTTP + danh sách lỗi validate của Laravel. */
export class ApiError extends Error {
  constructor(message, status, errors) {
    super(message);
    this.name = 'ApiError';
    this.status = status;
    this.errors = errors || {};
  }
}

function buildUrl(path, params) {
  const url = new URL(`${API_BASE}${path.startsWith('/') ? path : `/${path}`}`);

  Object.entries(params || {}).forEach(([key, value]) => {
    if (value === undefined || value === null || value === '') return;
    url.searchParams.set(key, String(value));
  });

  return url.toString();
}

async function parse(response) {
  const text = await response.text();
  let body = null;

  if (text) {
    try {
      body = JSON.parse(text);
    } catch {
      body = null;
    }
  }

  if (!response.ok) {
    throw new ApiError(
      body?.message || `Lỗi ${response.status} khi gọi API.`,
      response.status,
      body?.errors
    );
  }

  return body;
}

/**
 * GET dùng cho render phía máy chủ.
 *
 * @param {object} options
 * @param {number|false} options.revalidate  Số giây cache ISR; false = luôn lấy mới.
 */
export async function apiGet(path, params = {}, options = {}) {
  const { revalidate = 60, token, tags } = options;

  const init = {
    headers: {
      Accept: 'application/json',
      ...(token ? { Authorization: `Bearer ${token}` } : {}),
    },
  };

  if (revalidate === false || token) {
    init.cache = 'no-store';
  } else {
    init.next = { revalidate, ...(tags ? { tags } : {}) };
  }

  return parse(await fetch(buildUrl(path, params), init));
}

/** GET nhưng trả về null thay vì ném lỗi khi 404 — dùng cho trang chi tiết. */
export async function apiGetOrNull(path, params = {}, options = {}) {
  try {
    return await apiGet(path, params, options);
  } catch (error) {
    if (error instanceof ApiError && error.status === 404) return null;
    throw error;
  }
}

/** Gọi API có thân request (POST/PUT/DELETE) — chủ yếu từ phía trình duyệt. */
export async function apiSend(method, path, body, options = {}) {
  const { token, params } = options;
  const isFormData = typeof FormData !== 'undefined' && body instanceof FormData;

  const response = await fetch(buildUrl(path, params), {
    method,
    cache: 'no-store',
    headers: {
      Accept: 'application/json',
      ...(isFormData ? {} : { 'Content-Type': 'application/json' }),
      ...(token ? { Authorization: `Bearer ${token}` } : {}),
    },
    body: isFormData ? body : body === undefined ? undefined : JSON.stringify(body),
  });

  return parse(response);
}

export const apiPost = (path, body, options) => apiSend('POST', path, body, options);
export const apiPut = (path, body, options) => apiSend('PUT', path, body, options);
export const apiDelete = (path, options) => apiSend('DELETE', path, undefined, options);
