'use client';

import ResourceList from '@/components/admin/ResourceList';
import { departmentsResource } from '@/config/adminResources';

export default function Page() {
  return <ResourceList config={departmentsResource} />;
}
