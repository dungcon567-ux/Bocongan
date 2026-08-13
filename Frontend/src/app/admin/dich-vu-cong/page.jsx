'use client';

import ResourceList from '@/components/admin/ResourceList';
import { servicesResource } from '@/config/adminResources';

export default function Page() {
  return <ResourceList config={servicesResource} />;
}
