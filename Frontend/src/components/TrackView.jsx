'use client';

import { useEffect } from 'react';
import { apiGet } from '@/lib/api';

/**
 * Cộng lượt xem một lần cho mỗi lần người dùng thật mở trang.
 *
 * Trang chi tiết được render sẵn và cache lại nên không thể đếm ở phía máy chủ
 * (một lần render phục vụ nhiều người xem). Vì vậy gọi lại API kèm `track=1`
 * từ trình duyệt.
 */
export default function TrackView({ path }) {
  useEffect(() => {
    apiGet(path, { track: 1 }, { revalidate: false }).catch(() => {});
  }, [path]);

  return null;
}
