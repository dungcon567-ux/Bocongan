'use client';

import ResourceForm from '@/components/admin/ResourceForm';
import { hotlinesResource } from '@/config/adminResources';

export default function Page() {
  return <ResourceForm config={hotlinesResource} />;
}
