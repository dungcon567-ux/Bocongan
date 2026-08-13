'use client';

import { useEffect, useState } from 'react';
import ResourceList from '@/components/admin/ResourceList';
import { postsResource } from '@/config/adminResources';
import { adminGet } from '@/lib/adminApi';

export default function Page() {
  const [categories, setCategories] = useState([]);

  useEffect(() => {
    adminGet('/admin/categories', { per_page: 100 })
      .then((res) => setCategories(res.data || []))
      .catch(() => {});
  }, []);

  return (
    <ResourceList
      config={postsResource}
      extraFilters={({ params, setParam }) => (
        <>
          <select
            className="form-select w-auto"
            value={params.category || ''}
            onChange={(e) => setParam({ category: e.target.value })}
          >
            <option value="">Tất cả chuyên mục</option>
            {categories.map((c) => (
              <option key={c.id} value={c.id}>{c.name}</option>
            ))}
          </select>

          <select
            className="form-select w-auto"
            value={params.featured ?? ''}
            onChange={(e) => setParam({ featured: e.target.value })}
          >
            <option value="">Tất cả</option>
            <option value="1">Nổi bật</option>
            <option value="0">Bình thường</option>
          </select>
        </>
      )}
    />
  );
}
