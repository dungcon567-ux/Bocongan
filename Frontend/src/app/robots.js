import { SITE_URL } from '@/lib/api';

export default function robots() {
  return {
    rules: {
      userAgent: '*',
      allow: '/',
      disallow: ['/admin', '/tim-kiem'],
    },
    sitemap: `${SITE_URL}/sitemap.xml`,
  };
}
