'use client';

import Link from 'next/link';
import { useRouter } from 'next/navigation';
import { useEffect, useMemo, useState } from 'react';
import AdminShell from './AdminShell';
import {
  adminPost,
  adminPut,
  fieldErrors,
  uploadDocumentFile,
  uploadImage,
  useAdminRecord,
} from '@/lib/adminApi';

/** Chuyển ISO datetime sang định dạng <input type="datetime-local"> theo giờ máy. */
function toLocalInput(value) {
  if (!value) return '';
  const d = new Date(value);
  if (Number.isNaN(d.getTime())) return '';
  const pad = (n) => String(n).padStart(2, '0');
  return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
}

function initialValues(fields, record) {
  const values = {};

  for (const f of fields) {
    let value = record ? record[f.name] : undefined;

    if (value === undefined || value === null) {
      value = typeof f.defaultValue === 'function' ? f.defaultValue() : f.defaultValue;
    }

    if (f.type === 'checkbox') values[f.name] = Boolean(value);
    else if (f.type === 'datetime') values[f.name] = toLocalInput(value);
    else values[f.name] = value ?? '';
  }

  // Quan hệ được API trả về dạng object — form chỉ cần khoá ngoại.
  if (record?.category?.id !== undefined && 'category_id' in values) {
    values.category_id = record.category.id;
  }

  return values;
}

function ImageField({ field, value, onChange }) {
  const [uploading, setUploading] = useState(false);
  const [error, setError] = useState(null);

  const pick = async (e) => {
    const file = e.target.files?.[0];
    if (!file) return;

    setUploading(true);
    setError(null);

    try {
      const res = await uploadImage(file, field.folder || 'misc');
      onChange(res.path);
    } catch (err) {
      setError(err.message);
    } finally {
      setUploading(false);
      e.target.value = '';
    }
  };

  return (
    <>
      {value && (
        // eslint-disable-next-line @next/next/no-img-element
        <img
          src={value.startsWith('http') ? value : `${process.env.NEXT_PUBLIC_BACKEND_URL || ''}${value}`}
          alt=""
          className="w-full aspect-video object-cover rounded border border-slate-200 mb-3"
        />
      )}

      <label className="form-label">Tải ảnh lên</label>
      <input type="file" accept="image/*" onChange={pick} disabled={uploading} className="form-input" />
      <p className="form-help">
        {uploading ? 'Đang tải lên…' : 'JPG, PNG, WEBP, SVG — tối đa 5MB. Hoặc nhập đường dẫn bên dưới.'}
      </p>
      {error && <p className="form-error">{error}</p>}

      <label className="form-label mt-3">Đường dẫn ảnh</label>
      <input
        type="text"
        value={value || ''}
        onChange={(e) => onChange(e.target.value)}
        maxLength={500}
        className="form-input font-mono text-xs"
        placeholder={field.placeholder || '/images/...'}
      />
    </>
  );
}

/** Tải tệp văn bản (PDF/DOC/XLS) — khác ImageField ở chỗ không xem trước được. */
function DocumentFileField({ field, value, onChange }) {
  const [uploading, setUploading] = useState(false);
  const [error, setError] = useState(null);

  const pick = async (e) => {
    const file = e.target.files?.[0];
    if (!file) return;

    setUploading(true);
    setError(null);

    try {
      const res = await uploadDocumentFile(file);
      onChange(res.path);
    } catch (err) {
      setError(err.message);
    } finally {
      setUploading(false);
      e.target.value = '';
    }
  };

  const href = value?.startsWith('http')
    ? value
    : value
      ? `${process.env.NEXT_PUBLIC_BACKEND_URL || ''}${value}`
      : null;

  return (
    <div>
      <label className="form-label">{field.label}</label>

      {href && (
        <a
          href={href}
          target="_blank"
          rel="noopener"
          className="flex items-center gap-2 p-2.5 mb-2 rounded border border-slate-200 bg-slate-50 text-sm text-slate-700 hover:border-slate-400"
        >
          <i className="fa-solid fa-file-pdf" style={{ color: '#a8071a' }} />
          <span className="truncate flex-1 font-mono text-xs">{value}</span>
          <i className="fa-solid fa-arrow-up-right-from-square text-xs" />
        </a>
      )}

      <input
        type="file"
        accept=".pdf,.doc,.docx,.xls,.xlsx"
        onChange={pick}
        disabled={uploading}
        className="form-input"
      />
      <p className="form-help">
        {uploading ? 'Đang tải lên…' : 'PDF, DOC, DOCX, XLS, XLSX — tối đa 10MB. Hoặc nhập đường dẫn bên dưới.'}
      </p>
      {error && <p className="form-error">{error}</p>}

      <input
        type="text"
        value={value || ''}
        onChange={(e) => onChange(e.target.value)}
        maxLength={500}
        className="form-input font-mono text-xs mt-2"
        placeholder="/documents/... hoặc https://..."
      />
    </div>
  );
}

function Field({ field, value, error, onChange, options }) {
  const common = {
    name: field.name,
    required: field.required,
    maxLength: field.maxLength,
    placeholder: field.placeholder,
  };

  if (field.type === 'file') {
    return <DocumentFileField field={field} value={value} onChange={onChange} />;
  }

  if (field.type === 'checkbox') {
    return (
      <label className="flex items-center justify-between gap-3">
        <span className="text-sm font-semibold text-slate-700">
          {field.icon && <i className={`fa-solid fa-${field.icon} mr-2`} style={{ color: field.iconColor }} />}
          {field.label}
        </span>
        <span className="toggle">
          <input type="checkbox" checked={Boolean(value)} onChange={(e) => onChange(e.target.checked)} />
          <span className="toggle-slider" />
        </span>
      </label>
    );
  }

  return (
    <div className={field.wrapperClass}>
      <label className="form-label">
        {field.label}
        {field.required && <span className="text-rose-500"> *</span>}
      </label>

      {field.type === 'textarea' && (
        <textarea
          {...common}
          rows={field.rows || 4}
          value={value || ''}
          onChange={(e) => onChange(e.target.value)}
          className={`form-textarea ${field.inputClass || ''}`}
          style={field.style}
        />
      )}

      {field.type === 'select' && (
        <select
          {...common}
          value={value ?? ''}
          onChange={(e) => onChange(e.target.value)}
          className="form-select"
        >
          <option value="">{field.emptyLabel || '— Chọn —'}</option>
          {(options || field.options || []).map((o) => (
            <option key={o.value} value={o.value}>{o.label}</option>
          ))}
        </select>
      )}

      {field.type === 'image' && <ImageField field={field} value={value} onChange={onChange} />}

      {!['textarea', 'select', 'image', 'checkbox', 'file'].includes(field.type) && (
        <input
          {...common}
          type={field.type === 'datetime' ? 'datetime-local' : field.type || 'text'}
          value={value ?? ''}
          onChange={(e) => onChange(e.target.value)}
          className={`form-input ${field.inputClass || ''}`}
        />
      )}

      {field.help && <p className="form-help">{field.help}</p>}
      {error && <p className="form-error">{error}</p>}
    </div>
  );
}

/**
 * Form thêm/sửa dùng chung. Bố cục hai cột: trường có `side: true`
 * nằm ở cột phải, còn lại ở cột trái — giống bản Blade.
 */
export default function ResourceForm({ config, id, selectOptions = {} }) {
  const router = useRouter();
  const isEdit = Boolean(id);
  const { record, loading } = useAdminRecord(config.apiPath, id);

  const [values, setValues] = useState(() => initialValues(config.fields, null));
  const [errors, setErrors] = useState({});
  const [message, setMessage] = useState(null);
  const [saving, setSaving] = useState(false);

  useEffect(() => {
    if (isEdit && record) setValues(initialValues(config.fields, record));
  }, [isEdit, record, config.fields]);

  const [mainFields, sideFields] = useMemo(
    () => [config.fields.filter((f) => !f.side), config.fields.filter((f) => f.side)],
    [config.fields]
  );

  const setValue = (name) => (value) => setValues((prev) => ({ ...prev, [name]: value }));

  const submit = async (e) => {
    e.preventDefault();
    if (saving) return;

    setSaving(true);
    setErrors({});
    setMessage(null);

    const payload = { ...values };
    // Trường rỗng gửi null để Laravel nhận `nullable` thay vì chuỗi rỗng.
    for (const f of config.fields) {
      if (f.type !== 'checkbox' && payload[f.name] === '') payload[f.name] = null;
    }

    try {
      if (isEdit) await adminPut(`${config.apiPath}/${id}`, payload);
      else await adminPost(config.apiPath, payload);

      router.push(config.basePath);
      router.refresh();
    } catch (err) {
      setErrors(fieldErrors(err));
      setMessage(err.message);
      setSaving(false);
    }
  };

  const pageTitle = isEdit ? `Sửa ${config.singular}` : `${config.singular} mới`;

  if (isEdit && loading) {
    return (
      <AdminShell breadcrumb={config.breadcrumb} pageTitle={pageTitle}>
        <div className="card card-padded text-center" style={{ padding: '3rem' }}>
          <i className="fa-solid fa-spinner fa-spin text-2xl" style={{ color: 'var(--ax-gold)' }} />
        </div>
      </AdminShell>
    );
  }

  // Trường tải tệp chiếm nhiều chỗ nên tách ra thẻ riêng thay vì nhét chung thẻ "Lưu".
  const isUpload = (f) => f.type === 'image' || f.type === 'file';
  const sideGrouped = sideFields.filter((f) => ! isUpload(f) && f.group !== 'relation');
  const relationFields = sideFields.filter((f) => f.group === 'relation');
  const uploadFields = sideFields.filter(isUpload);

  return (
    <AdminShell breadcrumb={config.breadcrumb} pageTitle={pageTitle}>
      {message && (
        <div className="alert alert-error mb-5">
          <i className="fa-solid fa-triangle-exclamation mt-0.5" />
          <div>{message}</div>
        </div>
      )}

      <form onSubmit={submit} className="grid lg:grid-cols-3 gap-5">
        <div className="lg:col-span-2 space-y-5">
          {mainFields.map((f) => (
            <div className="card card-padded" key={f.name}>
              <Field
                field={f}
                value={values[f.name]}
                error={errors[f.name]}
                onChange={setValue(f.name)}
                options={selectOptions[f.name]}
              />
            </div>
          ))}
        </div>

        <aside className="space-y-5">
          <div className="card card-padded">
            <h3 className="font-bold text-slate-900 mb-3">
              <i className="fa-solid fa-paper-plane" style={{ color: '#a8071a' }} /> Lưu
            </h3>

            <div className="space-y-3">
              {sideGrouped.map((f) => (
                <Field
                  key={f.name}
                  field={f}
                  value={values[f.name]}
                  error={errors[f.name]}
                  onChange={setValue(f.name)}
                  options={selectOptions[f.name]}
                />
              ))}
            </div>

            <div className="mt-5 pt-4 border-t border-slate-100 flex gap-2">
              <button type="submit" disabled={saving} className="btn btn-primary flex-1 justify-center">
                <i className={saving ? 'fa-solid fa-spinner fa-spin' : `fa-solid fa-${isEdit ? 'save' : 'plus'}`} />
                {saving ? 'Đang lưu…' : isEdit ? 'Cập nhật' : 'Tạo mới'}
              </button>
              <Link href={config.basePath} className="btn btn-secondary">Huỷ</Link>
            </div>
          </div>

          {relationFields.map((f) => (
            <div className="card card-padded" key={f.name}>
              <Field
                field={f}
                value={values[f.name]}
                error={errors[f.name]}
                onChange={setValue(f.name)}
                options={selectOptions[f.name]}
              />
            </div>
          ))}

          {uploadFields.map((f) =>
            f.type === 'image' ? (
              <div className="card card-padded" key={f.name}>
                <h3 className="font-bold text-slate-900 mb-3">
                  <i className="fa-regular fa-image text-blue-500" /> {f.label}
                </h3>
                <ImageField field={f} value={values[f.name]} onChange={setValue(f.name)} />
                {errors[f.name] && <p className="form-error">{errors[f.name]}</p>}
              </div>
            ) : (
              <div className="card card-padded" key={f.name}>
                <h3 className="font-bold text-slate-900 mb-3">
                  <i className="fa-regular fa-file-lines text-blue-500" /> Tệp văn bản
                </h3>
                <DocumentFileField field={f} value={values[f.name]} onChange={setValue(f.name)} />
                {errors[f.name] && <p className="form-error">{errors[f.name]}</p>}
              </div>
            )
          )}
        </aside>
      </form>
    </AdminShell>
  );
}
