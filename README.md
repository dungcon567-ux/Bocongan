# Cổng thông tin điện tử Bộ Công an

Dự án được tách thành **hai ứng dụng độc lập** chạy song song:

```
Bocongan/
├── Backend/     Laravel 13 — API JSON thuần + phục vụ ảnh tải lên
└── Frontend/    Next.js 15 — giao diện SSR (công khai) + SPA (quản trị)
```

| | Backend | Frontend |
|---|---|---|
| Công nghệ | Laravel 13, PHP 8.3+, MySQL | Next.js 15 (App Router), React 19 |
| Cổng mặc định | `8000` | `3000` |
| Trách nhiệm | Dữ liệu, xác thực, upload | Toàn bộ HTML, SEO, giao diện |
| Xác thực | Sanctum personal access token | Lưu token ở `localStorage` |

Backend **không còn** view Blade nào. Toàn bộ giao diện cũ được lưu trữ ở
`_legacy-blade/` để đối chiếu — có thể xoá khi đã nghiệm thu.

---

## Chạy ở máy cá nhân

Cần **hai terminal**.

### 1. Backend

```bash
cd Backend
composer install
cp .env.example .env          # rồi điền thông tin MySQL
php artisan key:generate
php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8000
```

Biến môi trường quan trọng trong `Backend/.env`:

```dotenv
APP_URL=http://127.0.0.1:8000                 # dùng sinh URL tuyệt đối cho ảnh
FRONTEND_URL=http://localhost:3000            # origin được phép gọi API (CORS)
APP_LOCALE=vi
```

### 2. Frontend

```bash
cd Frontend
npm install
cp .env.example .env.local
npm run dev
```

`Frontend/.env.local`:

```dotenv
NEXT_PUBLIC_BACKEND_URL=http://127.0.0.1:8000
NEXT_PUBLIC_SITE_URL=http://localhost:3000
```

Mở http://localhost:3000. Khu quản trị: http://localhost:3000/admin

---

## Bản đồ đường dẫn

Đường dẫn công khai giữ **nguyên như bản Blade cũ**, nên không mất thứ hạng tìm kiếm.

| Trang | Frontend | API tương ứng |
|---|---|---|
| Trang chủ | `/` | `GET /api/home` |
| Tin tức | `/tin-tuc` | `GET /api/posts` |
| Chi tiết bài | `/tin-tuc/{slug}` | `GET /api/posts/{slug}` |
| Chuyên mục | `/chuyen-muc/{slug}` | `GET /api/categories/{slug}` |
| Văn bản | `/van-ban` | `GET /api/documents` |
| Chi tiết văn bản | `/van-ban/{id}` | `GET /api/documents/{id}` |
| Dịch vụ công | `/dich-vu-cong` | `GET /api/services` |
| Đơn vị | `/don-vi` | `GET /api/departments` |
| Giới thiệu | `/gioi-thieu` | `GET /api/about` |
| Liên hệ | `/lien-he` | `GET /api/hotlines`, `POST /api/contact` |
| Tìm kiếm | `/tim-kiem?q=` | `GET /api/search` |
| Tố giác | `/to-giac` | `POST /api/crime-reports` (multipart, kèm tệp) |
| Đã tiếp nhận | `/to-giac/da-tiep-nhan?case=` | `GET /api/crime-reports/{case_no}` |
| Sitemap | `/sitemap.xml` | `GET /api/seo/sitemap` |
| RSS | `/feed` | `GET /api/seo/feed` |
| robots | `/robots.txt` | — |

Khu quản trị (đều `noindex`):

| Trang | Đường dẫn |
|---|---|
| Đăng nhập | `/admin/dang-nhap` |
| Tổng quan | `/admin` |
| Bài viết | `/admin/bai-viet` |
| Chuyên mục | `/admin/chuyen-muc` |
| Banner | `/admin/banner` |
| Lãnh đạo | `/admin/lanh-dao` |
| Đơn vị | `/admin/don-vi` |
| Dịch vụ công | `/admin/dich-vu-cong` |
| Đường dây nóng | `/admin/duong-day-nong` |
| Văn bản | `/admin/van-ban` |
| Tố giác | `/admin/to-giac` |
| Phản ánh, kiến nghị | `/admin/lien-he` |
| Đăng ký nhận tin | `/admin/dang-ky-nhan-tin` |
| Cấu hình | `/admin/cau-hinh` |

---

## Những điểm cần biết khi sửa code

**Ảnh tải lên vẫn do Laravel phục vụ.** DB lưu đường dẫn tương đối
(`/images/posts/abc.jpg`); `App\Support\Media::url()` ghép với `APP_URL`
thành URL tuyệt đối trước khi trả về API. Đổi `APP_URL` là ảnh đổi theo.

**Upload tách khỏi CRUD.** Frontend gọi `POST /api/admin/uploads` (ảnh) hoặc
`POST /api/admin/uploads/document` (PDF/DOC/XLS) để lấy đường dẫn, rồi mới gửi
form CRUD dưới dạng JSON thuần.

**Tệp đính kèm tố giác nằm ngoài thư mục public.** Đây là chứng cứ nên lưu ở
`storage/app/private/crime-reports/{mã hồ sơ}/`, không đoán được URL, chỉ tải
qua `GET /api/admin/crime-reports/{id}/attachments/{index}` sau khi xác thực.
API tham chiếu bằng chỉ số trong mảng chứ không nhận đường dẫn từ client.

**Phản ánh, kiến nghị được lưu vào bảng `contact_messages`** và gửi thư báo về
hộp thư cơ quan. Gửi thư hỏng chỉ ghi log — phản ánh đã lưu nên không mất.

**Đếm lượt truy cập** dựa trên `GET /api/bootstrap` — mỗi lần render một trang
công khai gọi đúng một lần, nên tương ứng 1 lượt xem trang.

**Lượt xem bài viết / lượt tải văn bản** được cộng từ trình duyệt qua tham số
`?track=1`, vì trang chi tiết được cache ISR (một lần render phục vụ nhiều người).

**CSS được tách theo khu vực** để hai hệ thống giao diện không ghi đè nhau:

- `Frontend/src/styles/globals.css` → Bootstrap + `site.css` (chỉ nhánh công khai)
- `Frontend/src/styles/admin-globals.css` → `admin.css` (chỉ nhánh `/admin`)

`site.css` và `admin.css` được trích **nguyên văn** từ các khối `<style>` trong
Blade cũ, nên giao diện giữ đúng như trước.

**Thêm một module quản trị mới**: khai báo trong
`Frontend/src/config/adminResources.jsx` rồi tạo 3 file mỏng
(`page.jsx`, `moi/page.jsx`, `[id]/page.jsx`) dùng `ResourceList` / `ResourceForm`.
Phía Laravel, kế thừa `Api\Admin\AdminCrudController` và khai báo `$model`,
`$resource`, `rules()`.

---

## Kiểm thử nhanh

```bash
# Backend
curl http://127.0.0.1:8000/api/bootstrap
php artisan route:list --path=api

# Frontend
cd Frontend && npm run build
```

Tài khoản quản trị mặc định (seeder): `admin@bocongan.gov.vn` / `admin123`.
**Phải đổi mật khẩu trước khi lên production.**

Xem [DEPLOY.md](DEPLOY.md) để triển khai.
