'use client';

import { use } from 'react';
import ResourceForm from '@/components/admin/ResourceForm';
import { departmentsResource } from '@/config/adminResources';

export default function Page({ params }) {
  const { id } = use(params);
  return <ResourceForm config={departmentsResource} id={id} />;
}
