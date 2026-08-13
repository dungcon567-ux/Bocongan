'use client';

import { useCallback, useEffect, useState } from 'react';
import { apiDelete, apiGet, apiPost, apiPut, ApiError } from './api';
import { getToken } from './auth';

/** Gọi API quản trị, tự đính kèm Bearer token đang lưu. */
export const adminGet = (path, params) => apiGet(path, params, { token: getToken(), revalidate: false });
export const adminPost = (path, body) => apiPost(path, body, { token: getToken() });
export const adminPut = (path, body) => apiPut(path, body, { token: getToken() });
export const adminDelete = (path) => apiDelete(path, { token: getToken() });

/**
 * Tải một danh sách có phân trang. `deps` đổi thì tự gọi lại;
 * `reload()` để làm mới sau khi thêm/sửa/xoá.
 */
export function useAdminList(path, params) {
  const [state, setState] = useState({ data: [], meta: {}, loading: true, error: null });
  const key = JSON.stringify(params || {});

  const load = useCallback(async () => {
    setState((s) => ({ ...s, loading: true, error: null }));
    try {
      const res = await adminGet(path, JSON.parse(key));
      setState({ data: res.data || [], meta: res.meta || {}, loading: false, error: null });
    } catch (error) {
      setState({ data: [], meta: {}, loading: false, error: error.message });
    }
  }, [path, key]);

  useEffect(() => {
    load();
  }, [load]);

  return { ...state, reload: load };
}

/** Tải một bản ghi để sửa. `id` rỗng nghĩa là tạo mới. */
export function useAdminRecord(path, id) {
  const [record, setRecord] = useState(null);
  const [loading, setLoading] = useState(Boolean(id));
  const [error, setError] = useState(null);

  useEffect(() => {
    if (!id) {
      setRecord(null);
      setLoading(false);
      return;
    }

    let cancelled = false;
    setLoading(true);

    adminGet(`${path}/${id}`)
      .then((res) => !cancelled && setRecord(res.data))
      .catch((e) => !cancelled && setError(e.message))
      .finally(() => !cancelled && setLoading(false));

    return () => {
      cancelled = true;
    };
  }, [path, id]);

  return { record, loading, error };
}

/** Tách lỗi 422 của Laravel thành { field: 'thông báo' }. */
export function fieldErrors(error) {
  if (!(error instanceof ApiError) || !error.errors) return {};
  return Object.fromEntries(
    Object.entries(error.errors).map(([field, messages]) => [field, messages[0]])
  );
}

/** Upload ảnh, trả về `{path, url}` — lưu `path` (tương đối) vào DB. */
export async function uploadImage(file, folder) {
  const body = new FormData();
  body.append('file', file);
  body.append('folder', folder);

  return apiPost('/admin/uploads', body, { token: getToken() });
}

/** Upload tệp văn bản (PDF/DOC/XLS) cho mục Văn bản pháp luật. */
export async function uploadDocumentFile(file) {
  const body = new FormData();
  body.append('file', file);

  return apiPost('/admin/uploads/document', body, { token: getToken() });
}
