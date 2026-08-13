'use client';

import { useEffect, useRef } from 'react';

/** Biểu đồ đường 14 ngày — dựng lại đúng cấu hình Chart.js của bản Blade. */
export default function PostsChart({ chart = [] }) {
  const canvasRef = useRef(null);
  const instanceRef = useRef(null);

  useEffect(() => {
    let cancelled = false;
    const canvas = canvasRef.current;
    if (!canvas) return;

    import('chart.js/auto').then(({ default: Chart }) => {
      if (cancelled) return;

      instanceRef.current?.destroy();

      instanceRef.current = new Chart(canvas, {
        type: 'line',
        data: {
          labels: chart.map((d) => d.label),
          datasets: [
            {
              label: 'Bài đăng',
              data: chart.map((d) => d.value),
              borderColor: '#fde047',
              backgroundColor: (c) => {
                const g = c.chart.ctx.createLinearGradient(0, 0, 0, 280);
                g.addColorStop(0, 'rgba(254,212,42,.35)');
                g.addColorStop(1, 'rgba(254,212,42,0)');
                return g;
              },
              borderWidth: 2.5,
              fill: true,
              tension: 0.35,
              pointRadius: 4,
              pointHoverRadius: 8,
              pointBackgroundColor: '#fde047',
              pointBorderColor: '#a8071a',
              pointBorderWidth: 2,
              pointHoverBackgroundColor: '#fff',
              pointHoverBorderColor: '#fde047',
            },
          ],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: {
              backgroundColor: 'rgba(6,8,15,.95)',
              titleColor: '#fde047',
              bodyColor: '#fff',
              padding: 12,
              borderColor: 'rgba(254,212,42,.4)',
              borderWidth: 1,
              titleFont: { weight: 700, size: 12 },
              bodyFont: { size: 13 },
              displayColors: false,
            },
          },
          scales: {
            x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 11 } } },
            y: {
              grid: { color: 'rgba(255,255,255,.08)' },
              ticks: { color: '#94a3b8', font: { size: 11 }, stepSize: 1 },
              beginAtZero: true,
            },
          },
        },
      });
    });

    return () => {
      cancelled = true;
      instanceRef.current?.destroy();
      instanceRef.current = null;
    };
  }, [chart]);

  return (
    <div style={{ height: 280 }}>
      <canvas ref={canvasRef} />
    </div>
  );
}
