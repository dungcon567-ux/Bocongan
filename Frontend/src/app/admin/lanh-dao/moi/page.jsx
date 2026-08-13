'use client';

import ResourceForm from '@/components/admin/ResourceForm';
import { leadersResource } from '@/config/adminResources';

export default function Page() {
  return <ResourceForm config={leadersResource} />;
}
