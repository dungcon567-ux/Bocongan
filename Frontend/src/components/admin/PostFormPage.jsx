'use client';

import { useEffect, useState } from 'react';
import ResourceForm from './ResourceForm';
import { postsResource } from '@/config/adminResources';
import { adminGet } from '@/lib/adminApi';

/** Form bài viết — cần nạp danh sách chuyên mục cho ô chọn. */
export default function PostFormPage({ id }) {
  const [categories, setCategories] = useState([]);

  useEffect(() => {
    adminGet('/admin/categories', { per_page: 100 })
      .then((res) => setCategories((res.data || []).map((c) => ({ value: c.id, label: c.name }))))
      .catch(() => {});
  }, []);

  return (
    <ResourceForm
      config={postsResource}
      id={id}
      selectOptions={{ category_id: categories }}
    />
  );
}
