'use client';

import { BACKEND_URL } from '@/lib/api';
import { formatDate, formatDateTime, formatNumber, excerpt } from '@/lib/format';

const mediaSrc = (path) => (!path ? null : path.startsWith('http') ? path : `${BACKEND_URL}${path}`);

function Thumb({ src, rounded = 'rounded' }) {
  if (!src) {
    return (
      <div className={`w-12 h-12 ${rounded} bg-slate-100 grid place-items-center text-slate-400 text-xs`}>
        <i className="fa-regular fa-image" />
      </div>
    );
  }
  // eslint-disable-next-line @next/next/no-img-element
  return <img src={mediaSrc(src)} alt="" className={`w-12 h-12 object-cover ${rounded} border border-slate-200`} />;
}

function ActiveBadge({ on }) {
  return on ? (
    <span className="badge badge-green"><i className="fa-solid fa-check text-[8px]" /> Hiện</span>
  ) : (
    <span className="badge badge-gray">Ẩn</span>
  );
}

const SORT_FIELD = {
  name: 'sort_order',
  label: 'Thứ tự hiển thị',
  type: 'number',
  side: true,
  help: 'Số nhỏ hiển thị trước.',
};

const ACTIVE_FIELD = {
  name: 'is_active',
  label: 'Đang hiển thị',
  type: 'checkbox',
  side: true,
  icon: 'eye',
  iconColor: '#059669',
  defaultValue: true,
};

/* ------------------------------------------------------------------ *
 * BÀI VIẾT
 * ------------------------------------------------------------------ */
export const postsResource = {
  apiPath: '/admin/posts',
  basePath: '/admin/bai-viet',
  breadcrumb: 'Nội dung',
  pageTitle: 'Quản lý bài viết',
  singular: 'bài viết',
  newLabel: 'Bài viết mới',
  searchPlaceholder: 'Tìm theo tiêu đề...',
  rowLabel: (r) => r.title,
  publicUrl: (r) => `/tin-tuc/${r.slug}`,
  columns: [
    { key: 'thumb', label: 'Ảnh', thClass: 'w-16', render: (r) => <Thumb src={r.thumbnail} /> },
    {
      key: 'title',
      label: 'Tiêu đề',
      tdClass: 'cell-full',
      render: (r) => (
        <>
          <span className="font-semibold text-slate-900 line-clamp-2">{r.title}</span>
          <div className="text-xs text-slate-500 mt-1 font-mono">{excerpt(r.slug, 50)}</div>
        </>
      ),
    },
    {
      key: 'category',
      label: 'Chuyên mục',
      thClass: 'hidden lg:table-cell',
      tdClass: 'hidden lg:table-cell',
      render: (r) =>
        r.category ? (
          <span
            className="badge"
            style={{ background: `${r.category.color || '#a8071a'}15`, color: r.category.color || '#a8071a' }}
          >
            <i className={`fa-solid fa-${r.category.icon || 'newspaper'} text-[9px]`} /> {r.category.name}
          </span>
        ) : (
          <span className="badge badge-gray">— Không có —</span>
        ),
    },
    {
      key: 'status',
      label: 'Trạng thái',
      thClass: 'text-center hidden md:table-cell',
      tdClass: 'text-center hidden md:table-cell',
      render: (r) => (
        <div className="flex flex-wrap justify-center gap-1">
          {r.is_featured && <span className="badge badge-yellow"><i className="fa-solid fa-star text-[8px]" /> Nổi bật</span>}
          {r.is_hot && <span className="badge badge-red"><i className="fa-solid fa-fire text-[8px]" /> Hot</span>}
          {!r.is_featured && !r.is_hot && <span className="badge badge-gray">—</span>}
        </div>
      ),
    },
    {
      key: 'views',
      label: 'Lượt xem',
      thClass: 'text-right hidden md:table-cell',
      tdClass: 'text-right text-slate-600 font-mono text-sm hidden md:table-cell',
      render: (r) => formatNumber(r.views),
    },
    {
      key: 'published',
      label: 'Ngày đăng',
      thClass: 'text-right whitespace-nowrap',
      tdClass: 'text-right text-xs text-slate-500 whitespace-nowrap',
      render: (r) => formatDateTime(r.published_at) || '—',
    },
  ],
  fields: [
    { name: 'title', label: 'Tiêu đề', required: true, maxLength: 255, inputClass: 'text-lg font-semibold', placeholder: 'Nhập tiêu đề bài viết...' },
    { name: 'slug', label: 'Slug (đường dẫn)', maxLength: 255, inputClass: 'font-mono text-sm', placeholder: 'tu-dong-tao-tu-tieu-de', help: 'Để trống để hệ thống tự sinh từ tiêu đề.' },
    { name: 'excerpt', label: 'Tóm tắt', type: 'textarea', rows: 3, maxLength: 1000, placeholder: 'Đoạn mô tả ngắn hiển thị trên danh sách...', help: 'Hiển thị ở trang danh sách và thẻ mô tả SEO.' },
    { name: 'content', label: 'Nội dung', type: 'textarea', rows: 14, required: true, inputClass: 'font-mono text-sm', style: { lineHeight: 1.6 }, help: 'Chấp nhận HTML cơ bản: <p>, <h2>, <ul><li>, <blockquote>, <a>.' },

    { name: 'published_at', label: 'Ngày đăng', type: 'datetime', side: true, defaultValue: () => new Date().toISOString() },
    { name: 'author', label: 'Tác giả', maxLength: 120, side: true, defaultValue: 'Cổng TTĐT Bộ Công an' },
    { name: 'is_featured', label: 'Tin nổi bật', type: 'checkbox', side: true, icon: 'star', iconColor: '#f59e0b' },
    { name: 'is_hot', label: 'Tin HOT', type: 'checkbox', side: true, icon: 'fire', iconColor: '#f43f5e' },

    { name: 'category_id', label: 'Chuyên mục', type: 'select', required: true, side: true, group: 'relation', emptyLabel: '— Chọn chuyên mục —' },
    { name: 'thumbnail', label: 'Ảnh đại diện', type: 'image', side: true, folder: 'posts', placeholder: '/images/posts/...' },
  ],
};

/* ------------------------------------------------------------------ *
 * CHUYÊN MỤC
 * ------------------------------------------------------------------ */
export const categoriesResource = {
  apiPath: '/admin/categories',
  basePath: '/admin/chuyen-muc',
  breadcrumb: 'Nội dung',
  pageTitle: 'Quản lý chuyên mục',
  singular: 'chuyên mục',
  newLabel: 'Chuyên mục mới',
  searchPlaceholder: 'Tìm theo tên...',
  rowLabel: (r) => r.name,
  publicUrl: (r) => `/chuyen-muc/${r.slug}`,
  columns: [
    {
      key: 'name',
      label: 'Tên chuyên mục',
      tdClass: 'cell-full',
      render: (r) => (
        <div className="flex items-center gap-2.5">
          <span className="w-8 h-8 rounded grid place-items-center shrink-0" style={{ background: `${r.color || '#a8071a'}18`, color: r.color || '#a8071a' }}>
            <i className={`fa-solid fa-${r.icon || 'newspaper'} text-xs`} />
          </span>
          <div className="min-w-0">
            <div className="font-semibold text-slate-900">{r.name}</div>
            <div className="text-xs text-slate-500 font-mono">{r.slug}</div>
          </div>
        </div>
      ),
    },
    { key: 'posts', label: 'Số bài', thClass: 'text-right', tdClass: 'text-right font-mono text-sm text-slate-600', render: (r) => formatNumber(r.posts_count) },
    { key: 'sort', label: 'Thứ tự', thClass: 'text-center hidden md:table-cell', tdClass: 'text-center hidden md:table-cell text-slate-500', render: (r) => r.sort_order ?? '—' },
    { key: 'active', label: 'Hiển thị', thClass: 'text-center', tdClass: 'text-center', render: (r) => <ActiveBadge on={r.is_active} /> },
  ],
  fields: [
    { name: 'name', label: 'Tên chuyên mục', required: true, maxLength: 200 },
    { name: 'slug', label: 'Slug', maxLength: 200, inputClass: 'font-mono text-sm', help: 'Để trống để tự sinh từ tên.' },
    { name: 'description', label: 'Mô tả', type: 'textarea', rows: 3, maxLength: 1000 },
    { name: 'icon', label: 'Icon (Font Awesome)', maxLength: 80, side: true, placeholder: 'newspaper', help: 'Chỉ nhập phần tên, ví dụ: newspaper' },
    { name: 'color', label: 'Màu', type: 'color', maxLength: 20, side: true, defaultValue: '#a8071a' },
    SORT_FIELD,
    ACTIVE_FIELD,
  ],
};

/* ------------------------------------------------------------------ *
 * BANNER
 * ------------------------------------------------------------------ */
export const bannersResource = {
  apiPath: '/admin/banners',
  basePath: '/admin/banner',
  breadcrumb: 'Nội dung',
  pageTitle: 'Quản lý banner',
  singular: 'banner',
  newLabel: 'Banner mới',
  searchPlaceholder: 'Tìm theo tiêu đề...',
  rowLabel: (r) => r.title,
  columns: [
    { key: 'image', label: 'Ảnh', thClass: 'w-16', render: (r) => <Thumb src={r.image} /> },
    {
      key: 'title',
      label: 'Tiêu đề',
      tdClass: 'cell-full',
      render: (r) => (
        <>
          <div className="font-semibold text-slate-900">{r.title}</div>
          {r.subtitle && <div className="text-xs text-slate-500 mt-1">{r.subtitle}</div>}
        </>
      ),
    },
    { key: 'cta', label: 'Nút CTA', thClass: 'hidden md:table-cell', tdClass: 'hidden md:table-cell text-sm text-slate-600', render: (r) => r.cta_text || '—' },
    { key: 'sort', label: 'Thứ tự', thClass: 'text-center hidden md:table-cell', tdClass: 'text-center hidden md:table-cell text-slate-500', render: (r) => r.sort_order ?? '—' },
    { key: 'active', label: 'Hiển thị', thClass: 'text-center', tdClass: 'text-center', render: (r) => <ActiveBadge on={r.is_active} /> },
  ],
  fields: [
    { name: 'title', label: 'Tiêu đề', required: true, maxLength: 255 },
    { name: 'subtitle', label: 'Tiêu đề phụ', maxLength: 255 },
    { name: 'description', label: 'Mô tả', type: 'textarea', rows: 3, maxLength: 1000 },
    { name: 'cta_text', label: 'Chữ trên nút', maxLength: 80, side: true },
    { name: 'cta_url', label: 'Liên kết nút', maxLength: 500, side: true, inputClass: 'font-mono text-xs' },
    SORT_FIELD,
    ACTIVE_FIELD,
    { name: 'image', label: 'Ảnh banner', type: 'image', side: true, folder: 'banners', placeholder: '/images/banners/...' },
  ],
};

/* ------------------------------------------------------------------ *
 * LÃNH ĐẠO
 * ------------------------------------------------------------------ */
export const leadersResource = {
  apiPath: '/admin/leaders',
  basePath: '/admin/lanh-dao',
  breadcrumb: 'Tổ chức',
  pageTitle: 'Quản lý lãnh đạo',
  singular: 'lãnh đạo',
  newLabel: 'Thêm lãnh đạo',
  searchPlaceholder: 'Tìm theo tên hoặc chức vụ...',
  rowLabel: (r) => r.full_name,
  columns: [
    { key: 'avatar', label: 'Ảnh', thClass: 'w-16', render: (r) => <Thumb src={r.avatar} rounded="rounded-full" /> },
    {
      key: 'name',
      label: 'Họ và tên',
      tdClass: 'cell-full',
      render: (r) => (
        <>
          <div className="font-semibold text-slate-900">{r.full_name}</div>
          <div className="text-xs text-slate-500 mt-1">{r.position}</div>
        </>
      ),
    },
    { key: 'rank', label: 'Cấp bậc', thClass: 'hidden md:table-cell', tdClass: 'hidden md:table-cell', render: (r) => <span className="badge badge-yellow">{r.rank}</span> },
    { key: 'yob', label: 'Năm sinh', thClass: 'text-center hidden lg:table-cell', tdClass: 'text-center hidden lg:table-cell text-slate-600', render: (r) => r.year_of_birth || '—' },
    { key: 'active', label: 'Hiển thị', thClass: 'text-center', tdClass: 'text-center', render: (r) => <ActiveBadge on={r.is_active} /> },
  ],
  fields: [
    { name: 'full_name', label: 'Họ và tên', required: true, maxLength: 200, inputClass: 'text-lg font-semibold' },
    { name: 'position', label: 'Chức vụ', required: true, maxLength: 200 },
    { name: 'biography', label: 'Tiểu sử', type: 'textarea', rows: 6, maxLength: 3000 },
    { name: 'party_position', label: 'Chức vụ Đảng', type: 'textarea', rows: 2, maxLength: 500 },
    { name: 'rank', label: 'Cấp bậc', required: true, maxLength: 80, side: true, placeholder: 'Đại tướng' },
    { name: 'year_of_birth', label: 'Năm sinh', type: 'number', side: true },
    { name: 'hometown', label: 'Quê quán', maxLength: 200, side: true },
    { name: 'ethnicity', label: 'Dân tộc', maxLength: 50, side: true },
    SORT_FIELD,
    ACTIVE_FIELD,
    { name: 'avatar', label: 'Ảnh chân dung', type: 'image', side: true, folder: 'leaders', placeholder: '/images/leaders/...' },
  ],
};

/* ------------------------------------------------------------------ *
 * ĐƠN VỊ
 * ------------------------------------------------------------------ */
export const departmentsResource = {
  apiPath: '/admin/departments',
  basePath: '/admin/don-vi',
  breadcrumb: 'Tổ chức',
  pageTitle: 'Quản lý đơn vị',
  singular: 'đơn vị',
  newLabel: 'Đơn vị mới',
  searchPlaceholder: 'Tìm theo tên hoặc mã...',
  rowLabel: (r) => r.name,
  columns: [
    {
      key: 'name',
      label: 'Tên đơn vị',
      tdClass: 'cell-full',
      render: (r) => (
        <div className="flex items-center gap-2.5">
          <span className="w-8 h-8 rounded grid place-items-center shrink-0" style={{ background: 'rgba(168,7,26,.1)', color: '#a8071a' }}>
            <i className={`fa-solid fa-${r.icon || 'building-shield'} text-xs`} />
          </span>
          <div className="min-w-0">
            <div className="font-semibold text-slate-900">{r.name}</div>
            {r.short_name && <div className="text-xs text-slate-500 font-mono">{r.short_name}</div>}
          </div>
        </div>
      ),
    },
    { key: 'phone', label: 'Điện thoại', thClass: 'hidden md:table-cell', tdClass: 'hidden md:table-cell font-mono text-sm text-slate-600', render: (r) => r.phone || '—' },
    { key: 'sort', label: 'Thứ tự', thClass: 'text-center hidden md:table-cell', tdClass: 'text-center hidden md:table-cell text-slate-500', render: (r) => r.sort_order ?? '—' },
    { key: 'active', label: 'Hiển thị', thClass: 'text-center', tdClass: 'text-center', render: (r) => <ActiveBadge on={r.is_active} /> },
  ],
  fields: [
    { name: 'name', label: 'Tên đơn vị', required: true, maxLength: 255 },
    { name: 'description', label: 'Mô tả chức năng', type: 'textarea', rows: 5, maxLength: 1000 },
    { name: 'short_name', label: 'Tên viết tắt', maxLength: 50, side: true, placeholder: 'A01' },
    { name: 'icon', label: 'Icon (Font Awesome)', maxLength: 80, side: true, placeholder: 'building-shield' },
    { name: 'phone', label: 'Điện thoại', maxLength: 50, side: true },
    { name: 'website', label: 'Website', maxLength: 255, side: true, inputClass: 'font-mono text-xs' },
    SORT_FIELD,
    ACTIVE_FIELD,
  ],
};

/* ------------------------------------------------------------------ *
 * DỊCH VỤ CÔNG
 * ------------------------------------------------------------------ */
export const servicesResource = {
  apiPath: '/admin/services',
  basePath: '/admin/dich-vu-cong',
  breadcrumb: 'Dịch vụ',
  pageTitle: 'Quản lý dịch vụ công',
  singular: 'dịch vụ',
  newLabel: 'Dịch vụ mới',
  searchPlaceholder: 'Tìm theo tên...',
  rowLabel: (r) => r.name,
  columns: [
    {
      key: 'name',
      label: 'Tên dịch vụ',
      tdClass: 'cell-full',
      render: (r) => (
        <div className="flex items-center gap-2.5">
          <span className="w-8 h-8 rounded grid place-items-center shrink-0" style={{ background: `${r.color || '#a8071a'}18`, color: r.color || '#a8071a' }}>
            <i className={`fa-solid fa-${r.icon || 'bolt'} text-xs`} />
          </span>
          <div className="min-w-0">
            <div className="font-semibold text-slate-900">{r.name}</div>
            <div className="text-xs text-slate-500 line-clamp-1">{excerpt(r.description, 70)}</div>
          </div>
        </div>
      ),
    },
    { key: 'url', label: 'Liên kết', thClass: 'hidden lg:table-cell', tdClass: 'hidden lg:table-cell text-xs font-mono text-slate-500', render: (r) => excerpt(r.url, 40) || '—' },
    { key: 'sort', label: 'Thứ tự', thClass: 'text-center hidden md:table-cell', tdClass: 'text-center hidden md:table-cell text-slate-500', render: (r) => r.sort_order ?? '—' },
    { key: 'active', label: 'Hiển thị', thClass: 'text-center', tdClass: 'text-center', render: (r) => <ActiveBadge on={r.is_active} /> },
  ],
  fields: [
    { name: 'name', label: 'Tên dịch vụ', required: true, maxLength: 255 },
    { name: 'description', label: 'Mô tả', type: 'textarea', rows: 4, maxLength: 1000 },
    { name: 'slug', label: 'Slug', maxLength: 255, side: true, inputClass: 'font-mono text-xs', help: 'Để trống để tự sinh.' },
    { name: 'url', label: 'Đường dẫn dịch vụ', maxLength: 500, side: true, inputClass: 'font-mono text-xs', placeholder: 'https://dichvucong.bocongan.gov.vn/...' },
    { name: 'icon', label: 'Icon (Font Awesome)', maxLength: 80, side: true, placeholder: 'bolt' },
    { name: 'color', label: 'Màu', type: 'color', maxLength: 20, side: true, defaultValue: '#a8071a' },
    SORT_FIELD,
    ACTIVE_FIELD,
  ],
};

/* ------------------------------------------------------------------ *
 * ĐƯỜNG DÂY NÓNG
 * ------------------------------------------------------------------ */
export const hotlinesResource = {
  apiPath: '/admin/hotlines',
  basePath: '/admin/duong-day-nong',
  breadcrumb: 'Dịch vụ',
  pageTitle: 'Quản lý đường dây nóng',
  singular: 'đường dây nóng',
  newLabel: 'Đường dây mới',
  searchPlaceholder: 'Tìm theo tên hoặc số...',
  rowLabel: (r) => r.name,
  columns: [
    {
      key: 'name',
      label: 'Tên',
      tdClass: 'cell-full',
      render: (r) => (
        <div className="flex items-center gap-2.5">
          <span className="w-8 h-8 rounded grid place-items-center shrink-0" style={{ background: `${r.color || '#a8071a'}18`, color: r.color || '#a8071a' }}>
            <i className={`fa-solid fa-${r.icon || 'phone'} text-xs`} />
          </span>
          <div className="min-w-0">
            <div className="font-semibold text-slate-900">{r.name}</div>
            <div className="text-xs text-slate-500 line-clamp-1">{excerpt(r.description, 60)}</div>
          </div>
        </div>
      ),
    },
    { key: 'phone', label: 'Số điện thoại', tdClass: 'font-mono font-semibold', render: (r) => r.phone },
    { key: 'sort', label: 'Thứ tự', thClass: 'text-center hidden md:table-cell', tdClass: 'text-center hidden md:table-cell text-slate-500', render: (r) => r.sort_order ?? '—' },
    { key: 'active', label: 'Hiển thị', thClass: 'text-center', tdClass: 'text-center', render: (r) => <ActiveBadge on={r.is_active} /> },
  ],
  fields: [
    { name: 'name', label: 'Tên đường dây', required: true, maxLength: 200 },
    { name: 'description', label: 'Mô tả', type: 'textarea', rows: 3, maxLength: 1000 },
    { name: 'phone', label: 'Số điện thoại', required: true, maxLength: 50, side: true, inputClass: 'font-mono' },
    { name: 'icon', label: 'Icon (Font Awesome)', maxLength: 80, side: true, placeholder: 'phone-volume' },
    { name: 'color', label: 'Màu', type: 'color', maxLength: 20, side: true, defaultValue: '#a8071a' },
    SORT_FIELD,
    ACTIVE_FIELD,
  ],
};

/* ------------------------------------------------------------------ *
 * VĂN BẢN
 * ------------------------------------------------------------------ */
export const DOCUMENT_TYPES = [
  { value: 'nghi_dinh', label: 'Nghị định' },
  { value: 'thong_tu', label: 'Thông tư' },
  { value: 'quyet_dinh', label: 'Quyết định' },
  { value: 'cong_van', label: 'Công văn' },
  { value: 'chi_thi', label: 'Chỉ thị' },
  { value: 'ke_hoach', label: 'Kế hoạch' },
  { value: 'thong_bao', label: 'Thông báo' },
  { value: 'luat', label: 'Luật' },
];

export const DOCUMENT_STATUSES = [
  { value: 'hieu_luc', label: 'Còn hiệu lực' },
  { value: 'het_hieu_luc', label: 'Hết hiệu lực' },
  { value: 'du_thao', label: 'Dự thảo' },
];

export const documentsResource = {
  apiPath: '/admin/documents',
  basePath: '/admin/van-ban',
  breadcrumb: 'Dịch vụ',
  pageTitle: 'Quản lý văn bản',
  singular: 'văn bản',
  newLabel: 'Văn bản mới',
  searchPlaceholder: 'Tìm theo tiêu đề hoặc số hiệu...',
  rowLabel: (r) => r.number,
  publicUrl: (r) => `/van-ban/${r.id}`,
  columns: [
    { key: 'number', label: 'Số hiệu', tdClass: 'font-mono text-sm whitespace-nowrap', render: (r) => r.number },
    { key: 'type', label: 'Loại', thClass: 'hidden md:table-cell', tdClass: 'hidden md:table-cell', render: (r) => <span className="badge badge-gray">{r.type_label}</span> },
    {
      key: 'title',
      label: 'Trích yếu',
      tdClass: 'cell-full',
      render: (r) => (
        <>
          <div className="font-semibold text-slate-900 line-clamp-2">{r.title}</div>
          {r.field && <div className="text-xs text-slate-500 mt-1">Lĩnh vực: {r.field}</div>}
        </>
      ),
    },
    { key: 'issued', label: 'Ngày BH', thClass: 'text-center hidden lg:table-cell', tdClass: 'text-center hidden lg:table-cell text-xs text-slate-500 whitespace-nowrap', render: (r) => formatDate(r.issued_date) || '—' },
    {
      key: 'status',
      label: 'Trạng thái',
      thClass: 'text-center',
      tdClass: 'text-center',
      render: (r) => (
        <span className={`badge badge-${r.status_badge === 'green' ? 'green' : r.status_badge === 'yellow' ? 'yellow' : 'gray'}`}>
          {r.status_label}
        </span>
      ),
    },
  ],
  fields: [
    { name: 'title', label: 'Trích yếu', required: true, maxLength: 500, inputClass: 'text-lg font-semibold' },
    { name: 'summary', label: 'Tóm tắt nội dung', type: 'textarea', rows: 6, maxLength: 2000 },
    { name: 'number', label: 'Số hiệu', required: true, maxLength: 100, side: true, inputClass: 'font-mono', placeholder: '02/2025/NĐ-CP' },
    { name: 'type', label: 'Loại văn bản', type: 'select', required: true, side: true, options: DOCUMENT_TYPES },
    { name: 'status', label: 'Trạng thái', type: 'select', required: true, side: true, options: DOCUMENT_STATUSES, defaultValue: 'hieu_luc' },
    { name: 'issuer', label: 'Cơ quan ban hành', maxLength: 200, side: true },
    { name: 'issued_date', label: 'Ngày ban hành', type: 'date', side: true },
    { name: 'effective_date', label: 'Ngày hiệu lực', type: 'date', side: true },
    { name: 'field', label: 'Lĩnh vực', maxLength: 200, side: true },
    { name: 'file_url', label: 'Tệp văn bản', type: 'file', side: true },
    { name: 'is_featured', label: 'Văn bản nổi bật', type: 'checkbox', side: true, icon: 'star', iconColor: '#f59e0b' },
  ],
};
