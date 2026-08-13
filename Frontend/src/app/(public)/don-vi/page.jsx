import Link from 'next/link';
import '@/styles/pages/departments.css';
import { apiGet } from '@/lib/api';

export const revalidate = 300;

export const metadata = {
  title: 'Đơn vị trực thuộc',
  description: 'Tổ chức và chức năng các Cục, Vụ thuộc Bộ Công an theo Nghị định 02/2025/NĐ-CP.',
  alternates: { canonical: '/don-vi' },
};

export default async function DepartmentsPage() {
  const { data: departments = [] } = await apiGet('/departments', {}, { revalidate: 300 });

  return (
    <>
      <section className="dx-section" style={{ paddingTop: '5rem', paddingBottom: '3rem' }}>
        <div className="dx-container">
          <div className="dx-crumb">
            <Link href="/"><i className="fa-solid fa-house me-1" />Trang chủ</Link>
            <i className="fa-solid fa-chevron-right sep" />
            <span className="dx-grad" style={{ fontWeight: 700 }}>Đơn vị trực thuộc</span>
          </div>
          <div className="dx-head">
            <span className="dx-kicker"><span className="dot" /> Cơ cấu tổ chức</span>
            <h1 className="dx-title">Các đơn vị <span className="grad">trực thuộc</span></h1>
            <p className="dx-lead">
              Tổ chức và chức năng các Cục, Vụ thuộc Bộ Công an theo Nghị định 02/2025/NĐ-CP.
            </p>
          </div>

          <div className="legal-callout" data-aos="fade-up">
            <i className="fa-solid fa-gavel" />
            <div>
              <strong>Nghị định số 02/2025/NĐ-CP</strong> ngày 18/02/2025 của Chính phủ quy định chức năng,
              nhiệm vụ, quyền hạn và cơ cấu tổ chức của Bộ Công an — hiệu lực từ <strong>01/3/2025</strong>.
              Lực lượng Công an địa phương tổ chức theo <strong>02 cấp</strong>: cấp tỉnh và cấp xã.
            </div>
          </div>
        </div>
      </section>

      <section className="dx-section" style={{ paddingTop: 0 }}>
        <div className="dx-container">
          <div className="dept-page-grid">
            {departments.map((d, i) => (
              <article className="dept-page-card" key={d.id} data-aos="fade-up" data-aos-delay={(i % 4) * 60}>
                <div className="dpc-head">
                  <div className="dpc-ico"><i className={`fa-solid fa-${d.icon || 'building-shield'}`} /></div>
                  {d.short_name && <span className="dpc-code">{d.short_name}</span>}
                </div>
                <h4 className="dpc-name">{d.name}</h4>
                {d.description && <p className="dpc-desc">{d.description}</p>}
              </article>
            ))}
          </div>
        </div>
      </section>
    </>
  );
}
