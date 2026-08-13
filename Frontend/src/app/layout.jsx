import { AuthProvider } from '@/lib/auth';
import { SITE_URL } from '@/lib/api';
import { getBootstrap } from '@/lib/site';

export const viewport = {
  themeColor: '#a8071a',
  width: 'device-width',
  initialScale: 1,
  viewportFit: 'cover',
};

export async function generateMetadata() {
  const { settings } = await getBootstrap();
  const siteName = settings.site_name || 'Bộ Công an Việt Nam';
  const description = settings.site_slogan || '';

  return {
    metadataBase: new URL(SITE_URL),
    title: {
      default: `${siteName} — Cổng thông tin điện tử`,
      template: '%s — Cổng thông tin điện tử',
    },
    description,
    keywords: [
      'Bộ Công an', 'Công an nhân dân', 'an ninh', 'trật tự',
      'dịch vụ công', 'VNeID', 'định danh điện tử',
    ],
    authors: [{ name: 'Bộ Công an Việt Nam' }],
    manifest: '/manifest.webmanifest',
    icons: {
      icon: [{ url: '/images/emblem/cand-emblem.svg', type: 'image/svg+xml' }],
      apple: '/images/emblem/cand-emblem.svg',
    },
    alternates: {
      types: { 'application/rss+xml': `${SITE_URL}/feed` },
    },
    openGraph: {
      type: 'website',
      siteName,
      title: `${siteName} — Cổng thông tin điện tử`,
      description,
      locale: 'vi_VN',
      images: ['/images/banners/ho-chi-minh-mausoleum.jpg'],
    },
    twitter: {
      card: 'summary_large_image',
      title: siteName,
      description,
      images: ['/images/banners/ho-chi-minh-mausoleum.jpg'],
    },
  };
}

/**
 * Layout gốc chỉ dựng khung HTML và bối cảnh đăng nhập.
 *
 * CSS được nạp ở từng nhánh: `(public)` dùng globals.css (Bootstrap + site.css),
 * `admin` dùng admin-globals.css. Tách như vậy để style hai khu không ghi đè nhau.
 */
export default function RootLayout({ children }) {
  return (
    <html lang="vi">
      <head>
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossOrigin="anonymous" />
        <link
          href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500&display=swap"
          rel="stylesheet"
        />
        <meta name="mobile-web-app-capable" content="yes" />
        <meta name="apple-mobile-web-app-capable" content="yes" />
        <meta name="format-detection" content="telephone=yes" />
      </head>
      <body>
        <AuthProvider>{children}</AuthProvider>
      </body>
    </html>
  );
}
