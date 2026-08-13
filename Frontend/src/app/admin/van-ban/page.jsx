'use client';

import ResourceList from '@/components/admin/ResourceList';
import { documentsResource } from '@/config/adminResources';

export default function Page() {
  return <ResourceList config={documentsResource} />;
}
