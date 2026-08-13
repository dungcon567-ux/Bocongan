import '@/styles/admin-globals.css';
import AdminEffects from '@/components/admin/AdminEffects';

export const metadata = {
  title: {
    default: 'Tổng quan',
    template: '%s · Quản trị Bộ Công an',
  },
  robots: { index: false, follow: false, nocache: true },
};

export const viewport = {
  themeColor: '#06080f',
};

export default function AdminLayout({ children }) {
  return (
    <>
      {children}
      <AdminEffects />
    </>
  );
}
