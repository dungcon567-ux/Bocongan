'use client';

import ResourceForm from '@/components/admin/ResourceForm';
import { bannersResource } from '@/config/adminResources';

export default function Page() {
  return <ResourceForm config={bannersResource} />;
}
