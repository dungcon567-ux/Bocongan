'use client';

import { use } from 'react';
import PostFormPage from '@/components/admin/PostFormPage';

export default function Page({ params }) {
  const { id } = use(params);
  return <PostFormPage id={id} />;
}
