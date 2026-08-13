# Hướng dẫn Deploy Production

## Trước khi deploy

### 1. Cập nhật `.env` cho production

```dotenv
APP_NAME="Bộ Công an Việt Nam"
APP_ENV=production
APP_KEY=base64:... (giữ nguyên hoặc generate mới qua: php artisan key:generate)
APP_DEBUG=false              # QUAN TRỌNG: tắt debug
APP_URL=https://bocongan.gov.vn

# Database
DB_CONNECTION=mysql
DB_HOST=...                  # production DB host
DB_PORT=3306
DB_DATABASE=bocongan
DB_USERNAME=...
DB_PASSWORD=...              # mật khẩu mạnh

# Cache & Session — đổi sang Redis nếu có
CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

# Mail (cho contact + newsletter)
MAIL_MAILER=smtp
MAIL_HOST=...
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@bocongan.gov.vn"
MAIL_FROM_NAME="${APP_NAME}"
```

### 2. Build assets production

```bash
npm install
npm run build
```

→ tạo `public/build/` với CSS/JS minified + gzip ~14KB (vs CDN ~70KB).

### 3. Optimize Laravel

```bash
composer install --no-dev --optimize-autoloader
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

### 4. Storage permissions

```bash
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
php artisan storage:link
```

### 5. HTTPS — bắt buộc

- Cài SSL certificate (Let's Encrypt: `certbot --nginx`)
- Force HTTPS trong `app/Providers/AppServiceProvider.php`:
  ```php
  public function boot() {
      if ($this->app->environment('production')) {
          \URL::forceScheme('https');
      }
  }
  ```

### 6. Bảo mật headers (web server)

**Nginx**:
```nginx
add_header X-Frame-Options "SAMEORIGIN" always;
add_header X-Content-Type-Options "nosniff" always;
add_header Referrer-Policy "strict-origin-when-cross-origin" always;
add_header Permissions-Policy "camera=(), microphone=(), geolocation=()" always;
add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;
```

### 7. Backup database

```bash
# Cronjob daily 2AM
0 2 * * * mysqldump -u user -p'pass' bocongan | gzip > /backups/bocongan-$(date +\%F).sql.gz
```

Giữ tối thiểu 30 ngày backup.

### 8. Update sitemap URL trong robots.txt

File: `public/robots.txt`
```
Sitemap: https://bocongan.gov.vn/sitemap.xml
```

Đã đúng — không cần đổi.

### 9. Update meta tags

Trong `resources/views/layouts/app.blade.php`:
- `<meta name="theme-color">` — màu thanh trình duyệt mobile
- `<meta property="og:image">` — ảnh share social

### 10. Test trước go-live

```bash
# Lint
php artisan test                        # nếu có test
# Health check
curl -I https://bocongan.gov.vn         # 200 + HSTS header
curl https://bocongan.gov.vn/sitemap.xml # valid XML
curl https://bocongan.gov.vn/robots.txt  # đúng nội dung

# SEO check
# - Google Search Console verify
# - Submit sitemap
# - Test với https://search.google.com/test/rich-results (JSON-LD)
# - Test với https://pagespeed.web.dev/ (mobile + desktop)
```

## Sau khi deploy

### Monitoring

- Setup log rotation cho `storage/logs/laravel.log` (logrotate)
- Setup error notification (Sentry, Bugsnag, hoặc tự build)
- Monitor uptime (UptimeRobot free)
- Setup analytics (Google Analytics 4 hoặc Plausible cho privacy)

### Maintenance

- Cập nhật Laravel + dependencies hàng tháng: `composer update`
- Update npm packages: `npm update && npm audit fix`
- Renew SSL (tự động nếu dùng Let's Encrypt + certbot)

### Performance khuyến nghị

- **CDN cho ảnh leaders/banners**: CloudFlare hoặc Bunny CDN
- **Image optimization**: chuyển ảnh `.webp` về responsive sizes (320w, 640w, 1280w) với `<picture>` srcset
- **Redis cache**: thay file cache mặc định bằng Redis cho tốc độ
- **Queue worker**: chạy `php artisan queue:work --tries=3` qua supervisor cho email/notification

## Tính năng nâng cao (tương lai)

- [ ] Tích hợp **VNeID SSO** — đăng nhập 1 lần với tài khoản định danh điện tử quốc gia
- [ ] **Đa ngôn ngữ** — Việt + Anh (Laravel Localization)
- [ ] **Tra cứu CMND/CCCD** — gọi API trung tâm dữ liệu quốc gia
- [ ] **Lịch tiếp công dân online** — booking system
- [ ] **Văn bản dự thảo lấy ý kiến** — workflow comment + voting
- [ ] **Mobile app** PWA installable (đã có manifest, chỉ cần service worker)
