import { cache } from 'react';
import { apiGet } from './api';

const FALLBACK = {
  settings: {},
  visits: { today: 0, week: 0, month: 0, total: 0, online: 1 },
  categories: [],
  hotlines: [],
};

/**
 * Dữ liệu header/footer. `cache` của React gộp nhiều lời gọi trong cùng một
 * request thành một; `revalidate` lo phần cache giữa các request.
 *
 * Nếu Backend chưa chạy, trả về giá trị mặc định để trang vẫn render được
 * thay vì đổ lỗi 500 toàn site.
 */
export const getBootstrap = cache(async () => {
  try {
    const data = await apiGet('/bootstrap', {}, { revalidate: 60 });
    return {
      settings: data.settings || {},
      visits: data.visits || FALLBACK.visits,
      categories: data.categories || [],
      hotlines: data.hotlines || [],
    };
  } catch (error) {
    console.error('[bootstrap] Không gọi được API:', error.message);
    return FALLBACK;
  }
});
