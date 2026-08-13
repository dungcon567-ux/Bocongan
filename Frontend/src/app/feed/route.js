import { apiGet, SITE_URL } from '@/lib/api';

export const revalidate = 600;

/** Thoát ký tự đặc biệt cho nội dung XML. */
function esc(value) {
  return String(value ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

/** CDATA không được chứa "]]>" — cắt chuỗi để không phá cấu trúc XML. */
function cdata(value) {
  return String(value ?? '').replace(/]]>/g, ']]&gt;');
}

export async function GET() {
  let posts = [];

  try {
    const data = await apiGet('/seo/feed', {}, { revalidate: 600 });
    posts = data.data || [];
  } catch (error) {
    console.error('[feed] Không gọi được API:', error.message);
  }

  const items = posts
    .map((p) => {
      const link = `${SITE_URL}/tin-tuc/${p.slug}`;
      return `    <item>
        <title>${esc(p.title)}</title>
        <link>${esc(link)}</link>
        <guid isPermaLink="true">${esc(link)}</guid>
        ${p.published_at ? `<pubDate>${esc(p.published_at)}</pubDate>` : ''}
        ${p.category ? `<category>${esc(p.category)}</category>` : ''}
        <description><![CDATA[${cdata(p.excerpt)}]]></description>
    </item>`;
    })
    .join('\n');

  const xml = `<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
<channel>
    <title>Bộ Công an Việt Nam — Tin tức &amp; Sự kiện</title>
    <link>${esc(SITE_URL)}</link>
    <atom:link href="${esc(`${SITE_URL}/feed`)}" rel="self" type="application/rss+xml"/>
    <description>Cổng thông tin điện tử chính thức Bộ Công an</description>
    <language>vi-VN</language>
    <lastBuildDate>${new Date().toUTCString()}</lastBuildDate>
${items}
</channel>
</rss>`;

  return new Response(xml, {
    headers: { 'Content-Type': 'application/rss+xml; charset=UTF-8' },
  });
}
