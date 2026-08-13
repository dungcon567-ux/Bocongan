# Hướng dẫn triển khai production

Kiến trúc mới cần **hai tiến trình** chạy đồng thời:

| | Tiến trình | Cổng nội bộ | Public |
|---|---|---|---|
| Backend | PHP-FPM (Laravel) | 9000 | `https://api.bocongan.gov.vn` |
| Frontend | Node (`next start`) | 3000 | `https://bocongan.gov.vn` |

Người dùng chỉ truy cập tên miền Frontend. Backend chỉ cần công khai để phục vụ
`/api/*` và `/images/*` (ảnh do quản trị viên tải lên).

---

## 1. Backend — Laravel API

### 1.1. Biến môi trường

```dotenv
APP_NAME="Bộ Công an Việt Nam"
APP_ENV=production
APP_DEBUG=false                                   # BẮT BUỘC tắt
APP_KEY=base64:...                                # php artisan key:generate
APP_LOCALE=vi

# Phải là URL công khai của chính Backend — dùng sinh URL ảnh tuyệt đối
APP_URL=https://api.bocongan.gov.vn

# Origin của Frontend được phép gọi API (nhiều origin ngăn bằng dấu phẩy)
FRONTEND_URL=https://bocongan.gov.vn

DB_CONNECTION=mysql
DB_HOST=...
DB_PORT=3306
DB_DATABASE=bocongan
DB_USERNAME=...
DB_PASSWORD=...                                   # mật khẩu mạnh

CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

MAIL_MAILER=smtp
MAIL_HOST=...
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_FROM_ADDRESS="noreply@bocongan.gov.vn"
MAIL_FROM_NAME="${APP_NAME}"
```

> `APP_URL` và `FRONTEND_URL` sai là hỏng ngay: ảnh không hiện (sai `APP_URL`)
> hoặc trình duyệt chặn CORS (sai `FRONTEND_URL`).

### 1.2. Cài đặt và tối ưu

```bash
cd Backend
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan event:cache
```

Không chạy `view:cache` — dự án không còn view Blade.
Không cần `npm` ở Backend nữa.

### 1.3. Quyền thư mục

```bash
chown -R www-data:www-data storage bootstrap/cache public/images public/documents
chmod -R 775 storage bootstrap/cache public/images public/documents
```

Ba thư mục cần quyền ghi:

| Thư mục | Nội dung | Truy cập qua web |
|---|---|---|
| `public/images` | Ảnh bài viết, banner, lãnh đạo | Có — công khai |
| `public/documents` | Tệp văn bản pháp luật (PDF/DOC) | Có — công khai |
| `storage/app/private/crime-reports` | Tệp đính kèm tin báo tố giác | **Không** — chỉ tải qua API có xác thực |

> Tệp đính kèm tố giác là chứng cứ. Tuyệt đối **không** đặt chúng dưới `public/`
> và không chạy `php artisan storage:link` trỏ vào thư mục này.

### 1.4. Nginx cho Backend

```nginx
server {
    listen 443 ssl http2;
    server_name api.bocongan.gov.vn;
    root /var/www/bocongan/Backend/public;

    index index.php;
    client_max_body_size 12M;              # khớp với LimitUploadSize middleware

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Ảnh tải lên — cache dài, phục vụ trực tiếp
    location /images/ {
        expires 30d;
        add_header Cache-Control "public, immutable";
        access_log off;
    }

    add_header X-Content-Type-Options "nosniff" always;
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;

    ssl_certificate     /etc/letsencrypt/live/api.bocongan.gov.vn/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/api.bocongan.gov.vn/privkey.pem;
}
```

---

## 2. Frontend — Next.js

### 2.1. Biến môi trường

```dotenv
NEXT_PUBLIC_BACKEND_URL=https://api.bocongan.gov.vn
NEXT_PUBLIC_SITE_URL=https://bocongan.gov.vn
```

> Hai biến này được nhúng vào bundle lúc **build**. Đổi giá trị thì phải
> `npm run build` lại, khởi động lại thôi không đủ.

### 2.2. Build và chạy

```bash
cd Frontend
npm ci
npm run build
npm run start          # next start -p 3000
```

Chạy nền bằng systemd:

```ini
# /etc/systemd/system/bocongan-frontend.service
[Unit]
Description=Bocongan Frontend (Next.js)
After=network.target

[Service]
Type=simple
User=www-data
WorkingDirectory=/var/www/bocongan/Frontend
Environment=NODE_ENV=production
ExecStart=/usr/bin/npm run start
Restart=always
RestartSec=5

[Install]
WantedBy=multi-user.target
```

```bash
systemctl enable --now bocongan-frontend
```

Dùng PM2 cũng được: `pm2 start npm --name bocongan-fe -- run start`.

### 2.3. Nginx cho Frontend

```nginx
server {
    listen 443 ssl http2;
    server_name bocongan.gov.vn;

    location / {
        proxy_pass http://127.0.0.1:3000;
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection 'upgrade';
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
        proxy_cache_bypass $http_upgrade;
    }

    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;
    add_header Permissions-Policy "camera=(), microphone=(), geolocation=()" always;
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;

    ssl_certificate     /etc/letsencrypt/live/bocongan.gov.vn/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/bocongan.gov.vn/privkey.pem;
}
```

---

## 3. Kiểm tra trước khi go-live

```bash
# Backend
curl https://api.bocongan.gov.vn/api/bootstrap        # JSON, HTTP 200
curl -I https://api.bocongan.gov.vn/images/emblem/cand-emblem.svg

# CORS — phải thấy Access-Control-Allow-Origin
curl -I -H "Origin: https://bocongan.gov.vn" https://api.bocongan.gov.vn/api/home

# Frontend
curl -I https://bocongan.gov.vn                       # 200 + HSTS
curl https://bocongan.gov.vn/sitemap.xml              # XML hợp lệ
curl https://bocongan.gov.vn/robots.txt
curl https://bocongan.gov.vn/feed                     # RSS hợp lệ

# Kiểm tra HTML đã render sẵn (SEO) — phải thấy tiêu đề bài viết trong nguồn
curl -s https://bocongan.gov.vn/tin-tuc | grep -o "<title>.*</title>"
```

Việc cần làm ngay sau khi lên:

- [ ] Đổi mật khẩu tài khoản `admin@bocongan.gov.vn`
- [ ] Google Search Console: xác minh + nộp `sitemap.xml`
- [ ] Kiểm tra JSON-LD tại https://search.google.com/test/rich-results
- [ ] Đo tốc độ tại https://pagespeed.web.dev/

---

## 4. Vận hành

### Cache và ISR

Trang công khai dùng ISR: dữ liệu được làm mới sau `revalidate` giây
(60s cho tin tức, 300s cho trang tĩnh, 3600s cho sitemap). Sửa nội dung trong
khu quản trị sẽ hiện ra sau khoảng thời gian đó, **không cần deploy lại**.

Muốn thấy ngay thì xoá cache Laravel rồi khởi động lại Frontend:

```bash
cd Backend && php artisan cache:clear
systemctl restart bocongan-frontend
```

### Sao lưu

```bash
# Cronjob 2h sáng hằng ngày
0 2 * * * mysqldump -u user -p'pass' bocongan | gzip > /backups/bocongan-$(date +\%F).sql.gz

# Tệp tải lên — không nằm trong DB, mất là không khôi phục được
0 3 * * * tar czf /backups/uploads-$(date +\%F).tar.gz \
    /var/www/bocongan/Backend/public/images \
    /var/www/bocongan/Backend/public/documents \
    /var/www/bocongan/Backend/storage/app/private
```

Giữ tối thiểu 30 ngày. Bản sao lưu chứa tệp đính kèm tố giác nên phải được
bảo vệ ở mức tương đương dữ liệu gốc.

### Theo dõi

- Log Laravel: `Backend/storage/logs/laravel.log` (cấu hình logrotate)
- Log Frontend: `journalctl -u bocongan-frontend -f`
- Uptime: theo dõi cả hai tên miền — Frontend chết thì người dùng thấy ngay,
  Backend chết thì trang vẫn hiện bản cache cho tới khi hết hạn ISR.

### Cập nhật định kỳ

```bash
cd Backend  && composer update && php artisan migrate
cd Frontend && npm update && npm audit fix && npm run build
systemctl restart bocongan-frontend
```

---

## 5. Thư điện tử — bắt buộc cấu hình

Form phản ánh gửi thư báo về hộp thư của cơ quan (lấy từ mục **Cấu hình → Email
liên hệ**, không có thì rơi về `MAIL_FROM_ADDRESS`). Nếu SMTP sai, phản ánh
**vẫn được lưu vào CSDL** và lỗi chỉ ghi vào log — không mất dữ liệu, nhưng cán
bộ sẽ không nhận được thông báo. Sau khi lên production nên gửi thử một phản ánh
rồi kiểm tra hộp thư.

Thư hiện gửi đồng bộ trong request. Nếu SMTP chậm làm người dùng phải chờ, chuyển
sang hàng đợi bằng cách chạy một worker:

```bash
php artisan queue:work --tries=3       # nên chạy qua supervisor/systemd
```

## 6. Service worker

`Frontend/public/sw.js` chỉ đăng ký ở bản production và chỉ phục vụ phần công
khai — bỏ qua hoàn toàn `/admin`, `/api`, `/feed`, `/sitemap.xml`.

Trang HTML dùng chiến lược **network-first** nên nội dung không bị cũ sau khi
deploy. Tài nguyên tĩnh của Next đã gắn mã băm vào tên nên cache-first an toàn.

Khi đổi logic service worker, phải tăng hằng số `VERSION` trong `sw.js`, nếu không
trình duyệt của người dùng cũ vẫn chạy bản cũ cho tới khi cache tự hết hạn.

## 7. Việc còn để ngỏ

- **Thư trả lời công dân** vẫn soạn thủ công: màn hình chi tiết phản ánh có nút
  mở ứng dụng thư với sẵn địa chỉ và tiêu đề, chưa gửi tự động từ hệ thống.
- **Xoá tin báo tố giác không xoá tệp đính kèm** trên đĩa (bản ghi chỉ xoá mềm).
  Nếu cần xoá vĩnh viễn theo quy định lưu trữ thì phải viết thêm lệnh dọn dẹp.
- **Tích hợp VNeID SSO**, đa ngôn ngữ Việt–Anh, lịch tiếp công dân trực tuyến —
  các hạng mục mở rộng chưa nằm trong phạm vi bản chuyển đổi này.
