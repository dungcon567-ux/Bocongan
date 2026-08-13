/** @type {import('next').NextConfig} */

// Ảnh do Laravel phục vụ từ public/images — cho phép next/image tối ưu từ origin đó.
const backendUrl = new URL(process.env.NEXT_PUBLIC_BACKEND_URL || 'http://localhost:8000');

const nextConfig = {
  reactStrictMode: true,
  images: {
    remotePatterns: [
      {
        protocol: backendUrl.protocol.replace(':', ''),
        hostname: backendUrl.hostname,
        port: backendUrl.port || '',
        pathname: '/images/**',
      },
    ],
  },
};

export default nextConfig;
