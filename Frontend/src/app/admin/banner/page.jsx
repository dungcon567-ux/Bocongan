'use client';

import ResourceList from '@/components/admin/ResourceList';
import { bannersResource } from '@/config/adminResources';

export default function Page() {
  return <ResourceList config={bannersResource} />;
}
