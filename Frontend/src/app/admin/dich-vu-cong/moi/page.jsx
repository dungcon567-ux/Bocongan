'use client';

import ResourceForm from '@/components/admin/ResourceForm';
import { servicesResource } from '@/config/adminResources';

export default function Page() {
  return <ResourceForm config={servicesResource} />;
}
