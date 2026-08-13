'use client';

import ResourceList from '@/components/admin/ResourceList';
import { leadersResource } from '@/config/adminResources';

export default function Page() {
  return <ResourceList config={leadersResource} />;
}
