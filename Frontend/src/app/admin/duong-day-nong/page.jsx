'use client';

import ResourceList from '@/components/admin/ResourceList';
import { hotlinesResource } from '@/config/adminResources';

export default function Page() {
  return <ResourceList config={hotlinesResource} />;
}
