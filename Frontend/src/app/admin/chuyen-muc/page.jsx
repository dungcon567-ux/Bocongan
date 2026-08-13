'use client';

import ResourceList from '@/components/admin/ResourceList';
import { categoriesResource } from '@/config/adminResources';

export default function Page() {
  return <ResourceList config={categoriesResource} />;
}
