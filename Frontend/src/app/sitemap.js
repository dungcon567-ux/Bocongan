import { apiGet, SITE_URL } from '@/lib/api';

export const revalidate = 3600;

const STATIC_ROUTES = [
  { path: '/', priority: 1.0, changeFrequency: 'daily' },
  { path: '/gioi-thieu', priority: 0.8, changeFrequency: 'monthly' },
  { path: '/tin-tuc', priority: 0.9, changeFrequency: 'daily' },
  { path: '/dich-vu-cong', priority: 0.9, changeFrequency: 'weekly' },
  { path: '/don-vi', priority: 0.7, changeFrequency: 'monthly' },
  { path: '/van-ban', priority: 0.8, changeFrequency: 'weekly' },
  { path: '/to-giac', priority: 0.7, changeFrequency: 'monthly' },
  { path: '/lien-he', priority: 0.7, changeFrequency: 'monthly' },
];

export default async function sitemap() {
  const entries = STATIC_ROUTES.map((route) => ({
    url: `${SITE_URL}${route.path}`,
    priority: route.priority,
    changeFrequency: route.changeFrequency,
  }));

  let data = { categories: [], posts: [] };
  try {
    data = await apiGet('/seo/sitemap', {}, { revalidate: 3600 });
  } catch (error) {
    // Backend chưa sẵn sàng — vẫn trả về các URL tĩnh thay vì hỏng cả sitemap.
    console.error('[sitemap] Không gọi được API:', error.message);
  }

  for (const c of data.categories || []) {
    entries.push({
      url: `${SITE_URL}/chuyen-muc/${c.slug}`,
      lastModified: c.lastmod ? new Date(c.lastmod) : undefined,
      priority: 0.7,
      changeFrequency: 'weekly',
    });
  }

  for (const p of data.posts || []) {
    entries.push({
      url: `${SITE_URL}/tin-tuc/${p.slug}`,
      lastModified: p.lastmod ? new Date(p.lastmod) : undefined,
      priority: 0.6,
      changeFrequency: 'weekly',
    });
  }

  return entries;
}
