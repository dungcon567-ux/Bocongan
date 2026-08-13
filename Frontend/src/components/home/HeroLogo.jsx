'use client';

import { useEffect, useRef } from 'react';

/** Huy hiệu 3D ở hero — nghiêng theo chuột (chỉ thiết bị có con trỏ). */
export default function HeroLogo() {
  const stageRef = useRef(null);

  useEffect(() => {
    const stage = stageRef.current;
    if (!stage) return;
    if (!window.matchMedia('(hover: hover)').matches) return;

    let raf = null;

    const onMove = (e) => {
      const r = stage.getBoundingClientRect();
      const x = (e.clientX - r.left) / r.width - 0.5;
      const y = (e.clientY - r.top) / r.height - 0.5;

      if (raf) cancelAnimationFrame(raf);
      raf = requestAnimationFrame(() => {
        stage.style.setProperty('--tilt-x', `${(x * 25).toFixed(2)}deg`);
        stage.style.setProperty('--tilt-y', `${(-y * 18).toFixed(2)}deg`);
      });
    };

    const onLeave = () => {
      stage.style.setProperty('--tilt-x', '0deg');
      stage.style.setProperty('--tilt-y', '0deg');
    };

    stage.addEventListener('mousemove', onMove);
    stage.addEventListener('mouseleave', onLeave);

    return () => {
      if (raf) cancelAnimationFrame(raf);
      stage.removeEventListener('mousemove', onMove);
      stage.removeEventListener('mouseleave', onLeave);
    };
  }, []);

  return (
    <div className="hero-right">
      <div className="hero-logo-stage" id="heroLogoStage" ref={stageRef}>
        <span className="ripple-wave w1" />
        <span className="ripple-wave w2" />
        <span className="ripple-wave w3" />
        <div className="conic-glow" />
        <div className="hero-logo-3d" id="heroLogo3d">
          <div className="hero-logo-tilt">
            <div className="hero-logo-inner">
              {/* eslint-disable-next-line @next/next/no-img-element */}
              <img src="/images/emblem/cand-emblem.svg" alt="Huy hiệu Bộ Công an Việt Nam" />
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
