# Backend — API Bộ Công an

Laravel 13 chạy ở chế độ **API thuần**: không còn view Blade, không còn build
asset. Nhiệm vụ duy nhất là trả JSON cho `Frontend/` và phục vụ ảnh tĩnh trong
`public/images/`.

Xem [../README.md](../README.md) để chạy toàn bộ dự án và
[../DEPLOY.md](../DEPLOY.md) để triển khai.

---

## Cấu trúc đáng chú ý

```
app/
├── Http/
│   ├── Controllers/Api/          Endpoint công khai
│   │   └── Admin/                Endpoint quản trị (cần token)
│   │       └── AdminCrudController.php   Khung CRUD dùng chung
│   ├── Middleware/
│   │   ├── EnsureApiAdmin.php    Chặn tài khoản không phải is_admin
│   │   ├── ForceJsonResponse.php Ép Accept: application/json
│   │   ├── LimitUploadSize.php   Chặn request > 12MB
│   │   └── TrackVisits.php       Đếm lượt xem qua /api/bootstrap
│   └── Resources/                Định dạng JSON trả về
├── Models/                       12 model Eloquent
└── Support/
    ├── Media.php                 Đổi đường dẫn ảnh thành URL tuyệt đối
    └── Concerns/HandlesImageUpload.php
```

---

## Endpoint công khai

Không cần xác thực. Có giới hạn tần suất ở các endpoint ghi.

| Method | Đường dẫn | Mô tả |
|---|---|---|
| GET | `/api/bootstrap` | Cấu hình site, lượt truy cập, chuyên mục, hotline (dữ liệu header/footer) |
| GET | `/api/home` | Toàn bộ dữ liệu trang chủ |
| GET | `/api/posts` | Danh sách bài viết (phân trang) |
| GET | `/api/posts/{slug}` | Chi tiết bài + liên quan + mới nhất. `?track=1` để cộng lượt xem |
| GET | `/api/categories` | Danh sách chuyên mục |
| GET | `/api/categories/{slug}` | Chuyên mục + bài viết (phân trang) |
| GET | `/api/documents` | Văn bản, lọc `s`, `type`, `status`, `year` |
| GET | `/api/documents/{id}` | Chi tiết văn bản. `?track=1` để cộng lượt tải |
| GET | `/api/services` | Dịch vụ công |
| GET | `/api/departments` | Đơn vị trực thuộc |
| GET | `/api/hotlines` | Đường dây nóng |
| GET | `/api/leaders` | Lãnh đạo |
| GET | `/api/about` | Bộ trưởng + thứ trưởng + đơn vị |
| GET | `/api/search?q=` | Tìm bài viết, dịch vụ, đơn vị |
| GET | `/api/seo/sitemap` | Slug + thời điểm sửa, để Next sinh sitemap |
| GET | `/api/seo/feed` | 30 bài mới nhất, để Next sinh RSS |
| GET | `/api/crime-reports/meta` | Danh mục, trạng thái và giới hạn tệp đính kèm |
| GET | `/api/crime-reports/{case_no}` | Tra cứu tin báo — **chỉ** trả trạng thái, không lộ nội dung hay tệp |
| POST | `/api/contact` | Gửi phản ánh — lưu DB + gửi thư báo — 3 lần/phút |
| POST | `/api/newsletter` | Đăng ký nhận tin — 5 lần/phút |
| POST | `/api/crime-reports` | Gửi tin báo tố giác (multipart, `attachments[]` tối đa 3 tệp × 3MB) — 5 lần/5 phút |

## Xác thực

| Method | Đường dẫn | Mô tả |
|---|---|---|
| POST | `/api/auth/login` | Trả `token` + `user`. Chỉ chấp nhận tài khoản `is_admin` — 10 lần/phút |
| GET | `/api/auth/me` | Thông tin tài khoản đang đăng nhập |
| POST | `/api/auth/logout` | Thu hồi token hiện tại |

Gửi kèm `Authorization: Bearer <token>` cho mọi endpoint quản trị.
Đăng nhập sai 5 lần sẽ bị khoá 60 giây theo cặp email + IP.

## Endpoint quản trị

Yêu cầu `auth:sanctum` **và** `is_admin`.

| Method | Đường dẫn | Mô tả |
|---|---|---|
| GET | `/api/admin/dashboard` | Số liệu tổng quan, biểu đồ 14 ngày, top chuyên mục |
| GET | `/api/admin/counts` | Chỉ số đếm cho sidebar (nhẹ, gọi mỗi lần chuyển trang) |
| POST | `/api/admin/uploads` | Ảnh — multipart `file` + `folder`. Trả `{path, url}` |
| POST | `/api/admin/uploads/document` | Tệp văn bản PDF/DOC/XLS — multipart `file`, tối đa 10MB |

CRUD đầy đủ (`index`, `store`, `show`, `update`, `destroy`) cho:

`posts` · `categories` · `banners` · `leaders` · `departments` ·
`services` · `hotlines` · `documents`

Riêng biệt:

| Method | Đường dẫn | Mô tả |
|---|---|---|
| GET/PUT/DELETE | `/api/admin/crime-reports[/{id}]` | Không có `store` — chỉ tiếp nhận từ trang công khai |
| GET | `/api/admin/crime-reports/{id}/attachments/{index}` | Tải tệp đính kèm từ ổ đĩa riêng tư |
| GET/PUT/DELETE | `/api/admin/contact-messages[/{id}]` | Phản ánh, kiến nghị của công dân |
| GET | `/api/admin/subscribers` | Danh sách đăng ký nhận tin |
| GET | `/api/admin/subscribers/export` | Tải CSV (UTF-8 BOM) |
| DELETE | `/api/admin/subscribers/{id}` | Huỷ đăng ký |
| GET/PUT | `/api/admin/settings` | Cấu hình site (whitelist 11 khoá) |

Tham số chung cho các endpoint danh sách: `page`, `per_page`, `s` (tìm kiếm).

---

## Quy ước

**Ảnh và tệp văn bản**: DB lưu đường dẫn tương đối (`/images/...`,
`/documents/...`); API trả URL tuyệt đối ghép từ `APP_URL`. Khi ghi
(`store`/`update`) thì gửi lại **đường dẫn tương đối** nhận được từ endpoint upload.

**Tệp đính kèm tố giác lưu khác chỗ**: `storage/app/private/crime-reports/{mã hồ sơ}/`
— ngoài thư mục web nên không truy cập trực tiếp được. `CrimeReportResource` chỉ
trả siêu dữ liệu (tên, dung lượng, kiểu MIME, chỉ số); tải tệp phải qua endpoint
có xác thực và tham chiếu bằng chỉ số, không nhận đường dẫn từ client.

**Upload tách khỏi CRUD**: các endpoint CRUD chỉ nhận JSON. Tải ảnh trước, lấy
`path`, rồi gửi kèm trong payload JSON.

**Lỗi validate** trả HTTP 422 với dạng chuẩn của Laravel:

```json
{ "message": "...", "errors": { "title": ["Trường tiêu đề là bắt buộc."] } }
```

**Thêm module CRUD mới**: kế thừa `Api\Admin\AdminCrudController`, khai báo
`$model`, `$resource`, `rules()`; tuỳ chọn `$searchable`, `$booleans`,
`$with`, `$withCount`, `$orderColumn`, và ghi đè `prepare()` / `applyFilters()`.

---

## Lệnh hay dùng

```bash
php artisan serve --host=127.0.0.1 --port=8000
php artisan route:list --path=api
php artisan migrate:fresh --seed        # XOÁ SẠCH dữ liệu rồi tạo lại
php artisan cache:clear
php artisan test
```
