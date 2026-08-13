'use client';

import ResourceForm from '@/components/admin/ResourceForm';
import { documentsResource } from '@/config/adminResources';

export default function Page() {
  return <ResourceForm config={documentsResource} />;
}
