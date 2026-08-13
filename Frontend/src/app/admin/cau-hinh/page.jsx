'use client';

import { useEffect, useState } from 'react';
import AdminShell from '@/components/admin/AdminShell';
import { adminGet, adminPut } from '@/lib/adminApi';
import { useAuth } from '@/lib/auth';

const LABELS = {
  site_name: 'Tên cổng thông tin',
  site_short_name: 'Tên viết tắt',
  site_slogan: 'Slogan',
  address: 'Địa chỉ chính',
  address_alt: 'Địa chỉ phụ',
  email: 'Email liên hệ',
  website_main: 'Website chính',
  website_alt: 'Website phụ',
  website_en: 'Website Tiếng Anh',
  hotline_main: 'Hotline chính',
  copyright: 'Bản quyền',
};

const GROUPS = {
  general: { title: 'Cấu hình chung', icon: 'gear' },
  contact: { title: 'Thông tin liên hệ', icon: 'address-card' },
};

const WIDE_KEYS = ['site_slogan', 'copyright'];

export default function SettingsPage() {
  const { user } = useAuth();
  const [groups, setGroups] = useState({});
  const [values, setValues] = useState({});
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);
  const [notice, setNotice] = useState(null);

  useEffect(() => {
    if (!user) return;

    adminGet('/admin/settings')
      .then((res) => {
        const data = res.data || {};
        setGroups(data);
        const flat = {};
        Object.values(data).flat().forEach((s) => {
          flat[s.key] = s.value ?? '';
        });
        setValues(flat);
      })
      .catch((e) => setNotice({ type: 'error', message: e.message }))
      .finally(() => setLoading(false));
  }, [user]);

  const save = async (e) => {
    e.preventDefault();
    setSaving(true);
    setNotice(null);

    try {
      const res = await adminPut('/admin/settings', { settings: values });
      setNotice({ type: 'success', message: res.message });
    } catch (err) {
      setNotice({ type: 'error', message: err.message });
    } finally {
      setSaving(false);
    }
  };

  return (
    <AdminShell breadcrumb="Hệ thống" pageTitle="Cấu hình hệ thống">
      {notice && (
        <div className={`alert alert-${notice.type === 'success' ? 'success' : 'error'} mb-5`}>
          <i className={`fa-solid ${notice.type === 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation'} mt-0.5`} />
          <div>{notice.message}</div>
        </div>
      )}

      {loading ? (
        <div className="card card-padded text-center" style={{ padding: '3rem' }}>
          <i className="fa-solid fa-spinner fa-spin text-2xl" style={{ color: 'var(--ax-gold)' }} />
        </div>
      ) : (
        <form onSubmit={save} className="max-w-4xl">
          <div className="space-y-5">
            {Object.entries(groups).map(([group, items]) => (
              <div className="card card-padded" key={group}>
                <div className="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
                  <div className="w-10 h-10 rounded-lg bg-rose-50 grid place-items-center" style={{ color: '#a8071a' }}>
                    <i className={`fa-solid fa-${GROUPS[group]?.icon || 'circle-info'}`} />
                  </div>
                  <div>
                    <h3 className="font-bold text-slate-900">{GROUPS[group]?.title || group}</h3>
                    <p className="text-xs text-slate-500">{items.length} mục</p>
                  </div>
                </div>

                <div className="grid md:grid-cols-2 gap-4">
                  {items.map((s) => {
                    const wide = WIDE_KEYS.includes(s.key);
                    const long = wide || (values[s.key] || '').length > 80;

                    return (
                      <div key={s.key} className={wide ? 'md:col-span-2' : undefined}>
                        <label className="form-label">{LABELS[s.key] || s.key}</label>
                        {long ? (
                          <textarea
                            rows={2}
                            className="form-textarea"
                            value={values[s.key] || ''}
                            onChange={(e) => setValues((v) => ({ ...v, [s.key]: e.target.value }))}
                          />
                        ) : (
                          <input
                            className="form-input"
                            value={values[s.key] || ''}
                            onChange={(e) => setValues((v) => ({ ...v, [s.key]: e.target.value }))}
                          />
                        )}
                        <p className="form-help font-mono">{s.key}</p>
                      </div>
                    );
                  })}
                </div>
              </div>
            ))}
          </div>

          <div className="mt-6 sticky bottom-4 z-10">
            <div className="card card-padded flex items-center justify-between">
              <p className="text-sm text-slate-600">Thay đổi sẽ được áp dụng ngay sau khi lưu.</p>
              <button type="submit" disabled={saving} className="btn btn-primary">
                <i className={saving ? 'fa-solid fa-spinner fa-spin' : 'fa-solid fa-save'} /> Lưu cấu hình
              </button>
            </div>
          </div>
        </form>
      )}
    </AdminShell>
  );
}
