# Frontend — Next.js

Giao diện cổng thông tin. Trang công khai render phía máy chủ (SSR/ISR) để giữ
SEO; khu quản trị chạy như một SPA phía trình duyệt.

Xem [../README.md](../README.md) để chạy toàn bộ dự án.

---

## Cấu trúc

```
src/
├── app/
│   ├── layout.jsx            Khung HTML + AuthProvider (dùng chung)
│   ├── (public)/             Nhánh công khai — nạp globals.css, header/footer
│   │   ├── layout.jsx
│   │   ├── page.jsx          Trang chủ
│   │   ├── tin-tuc/, van-ban/, chuyen-muc/, ...
│   ├── admin/                Nhánh quản trị — nạp admin-globals.css
│   │   ├── layout.jsx
│   │   ├── dang-nhap/
│   │   └── <module>/{page,moi,[id]}.jsx
│   ├── sitemap.js  robots.js  feed/route.js
│   └── not-found.jsx
├── components/
│   ├── SiteHeader, SiteFooter, ClientEffects, CandEmblem, Pagination…
│   ├── home/                 HeroLogo, HomeModals
│   └── admin/                AdminShell, ResourceList, ResourceForm, PostsChart…
├── config/adminResources.jsx Khai báo cột + trường cho từng module quản trị
├── lib/
│   ├── api.js                fetch có xử lý lỗi + cache ISR
│   ├── auth.jsx              Bối cảnh đăng nhập (token ở localStorage)
│   ├── adminApi.js           Hook danh sách / bản ghi cho khu quản trị
│   ├── site.js               getBootstrap() — dữ liệu header/footer
│   └── format.js             Ngày giờ, số, rút gọn văn bản (chuẩn tiếng Việt)
└── styles/
    ├── globals.css           Bootstrap + Tailwind + site.css   (công khai)
    ├── site.css              Trích nguyên văn từ layouts/app.blade.php
    ├── admin-globals.css     Tailwind + admin.css              (quản trị)
    ├── admin.css             Trích nguyên văn từ layouts/admin.blade.php
    └── pages/*.css           CSS riêng từng trang, cũng trích nguyên văn
```

## Biến môi trường

```dotenv
NEXT_PUBLIC_BACKEND_URL=http://127.0.0.1:8000
NEXT_PUBLIC_SITE_URL=http://localhost:3000
```

Cả hai được nhúng lúc build — đổi thì phải `npm run build` lại.

## Lệnh

```bash
npm run dev      # http://localhost:3000
npm run build
npm run start
```

---

## Những chỗ dễ vấp

**Tách CSS theo nhánh là cố ý.** `site.css` có nhiều quy tắc `!important` ép nền
tối cho trang công khai; nếu nạp chung sẽ phá giao diện sáng của khu quản trị.
Vì vậy `globals.css` chỉ nạp ở `(public)/layout.jsx`, `admin-globals.css` chỉ
nạp ở `admin/layout.jsx`.

**Tránh lệch hydration.** Mọi giá trị phụ thuộc thời điểm hiện tại phải tính một
phía duy nhất:

- `vnTodayLabel()` tính trên máy chủ theo giờ `Asia/Ho_Chi_Minh` rồi truyền
  xuống `SiteHeader` qua prop.
- `timeAgo()` chỉ gọi trong Server Component.
- URL chia sẻ trong `ShareButtons` lấy sau khi mount.

**Thời gian cache (ISR)** khai bằng `export const revalidate` ở đầu mỗi trang:
60s cho tin tức, 300s cho trang tĩnh, 3600s cho sitemap. Trang tìm kiếm và trang
tra cứu mã tố giác đặt `dynamic = 'force-dynamic'` vì phụ thuộc tham số URL.

**Lượt xem** không đếm được ở máy chủ (một lần render phục vụ nhiều người), nên
component `TrackView` gọi lại API kèm `?track=1` từ trình duyệt.

**Thêm module quản trị**: khai báo trong `config/adminResources.jsx` rồi tạo 3
file mỏng dùng `ResourceList` / `ResourceForm`. Trường có `side: true` sẽ nằm ở
cột phải; `group: 'relation'`, `type: 'image'` và `type: 'file'` được tách ra
thẻ riêng.

**Service worker** (`public/sw.js`) chỉ đăng ký ở bản production và chỉ phục vụ
nhánh công khai. Trang HTML dùng network-first để không hiện nội dung cũ sau khi
deploy; tài nguyên tĩnh của Next dùng cache-first vì tên đã gắn mã băm. Đổi logic
service worker thì **phải tăng hằng số `VERSION`**, nếu không trình duyệt của
người dùng cũ vẫn chạy bản cũ.

**Tệp tải xuống cần token** (CSV người đăng ký, tệp đính kèm tố giác) không dùng
được thẻ `<a href>` thường — phải `fetch` kèm `Authorization` rồi tạo blob URL.
Xem `AttachmentList.jsx` và trang `/admin/dang-ky-nhan-tin`.
