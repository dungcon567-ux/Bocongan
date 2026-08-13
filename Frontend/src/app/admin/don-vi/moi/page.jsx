'use client';

import ResourceForm from '@/components/admin/ResourceForm';
import { departmentsResource } from '@/config/adminResources';

export default function Page() {
  return <ResourceForm config={departmentsResource} />;
}
