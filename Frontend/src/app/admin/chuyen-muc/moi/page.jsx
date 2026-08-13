'use client';

import ResourceForm from '@/components/admin/ResourceForm';
import { categoriesResource } from '@/config/adminResources';

export default function Page() {
  return <ResourceForm config={categoriesResource} />;
}
