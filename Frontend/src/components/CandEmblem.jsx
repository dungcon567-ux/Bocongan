const RAYS = 16;

/** Huy hiệu CAND — chuyển thẳng từ partials/cand-emblem.blade.php */
export default function CandEmblem({ size = 200, animate = false, showText = true }) {
  const topArcId = `ce-arc-top-${size}`;
  const botArcId = `ce-arc-bot-${size}`;

  return (
    <svg
      viewBox="0 0 200 200"
      width={size}
      height={size}
      xmlns="http://www.w3.org/2000/svg"
      className={`cand-emblem${animate ? ' cand-emblem-animate' : ''}`}
      role="img"
      aria-label="Huy hiệu Bộ Công an Việt Nam"
    >
      <defs>
        <radialGradient id="ce-red" cx="35%" cy="30%" r="80%">
          <stop offset="0%" stopColor="#e9344a" />
          <stop offset="55%" stopColor="#b80f1f" />
          <stop offset="100%" stopColor="#4a060e" />
        </radialGradient>
        <linearGradient id="ce-gold" x1="0" y1="0" x2="1" y2="1">
          <stop offset="0%" stopColor="#fff5cf" />
          <stop offset="40%" stopColor="#fed42a" />
          <stop offset="100%" stopColor="#9d7012" />
        </linearGradient>
        <linearGradient id="ce-goldRing" x1="0" y1="0" x2="0" y2="1">
          <stop offset="0%" stopColor="#fed42a" />
          <stop offset="50%" stopColor="#c79a2a" />
          <stop offset="100%" stopColor="#7c5c10" />
        </linearGradient>
        <radialGradient id="ce-glow" cx="50%" cy="50%" r="50%">
          <stop offset="0%" stopColor="#fed42a" stopOpacity=".55" />
          <stop offset="100%" stopColor="#fed42a" stopOpacity="0" />
        </radialGradient>
        <filter id="ce-shadow" x="-10%" y="-10%" width="120%" height="120%">
          <feDropShadow dx="0" dy="2" stdDeviation="2" floodColor="#000" floodOpacity=".35" />
        </filter>
      </defs>

      {/* Quầng sáng */}
      <circle cx="100" cy="100" r="100" fill="url(#ce-glow)" />

      {/* Vòng vàng kép bên ngoài */}
      <circle cx="100" cy="100" r="96" fill="none" stroke="url(#ce-goldRing)" strokeWidth="1.2" opacity=".95" />
      <circle cx="100" cy="100" r="91" fill="none" stroke="url(#ce-goldRing)" strokeWidth=".6" opacity=".7" />

      {/* Đĩa đỏ */}
      <circle cx="100" cy="100" r="86" fill="url(#ce-red)" filter="url(#ce-shadow)" />

      {/* Vòng vàng bên trong */}
      <circle cx="100" cy="100" r="82" fill="none" stroke="#fed42a" strokeWidth=".7" opacity=".55" />
      <circle cx="100" cy="100" r="64" fill="none" stroke="#fed42a" strokeWidth=".5" opacity=".35" strokeDasharray="1,3" />

      {showText && (
        <>
          <path id={topArcId} d="M 30 100 A 70 70 0 0 1 170 100" fill="none" />
          <text
            fontFamily="'DM Serif Display', Georgia, serif"
            fontSize="13.5"
            letterSpacing="3"
            fill="#fed42a"
            fontWeight="600"
          >
            <textPath href={`#${topArcId}`} startOffset="50%" textAnchor="middle">
              ★ BỘ CÔNG AN ★
            </textPath>
          </text>

          <path id={botArcId} d="M 38 110 A 65 65 0 0 0 162 110" fill="none" />
          <text
            fontFamily="'Be Vietnam Pro', sans-serif"
            fontSize="7"
            letterSpacing="3.5"
            fill="#fed42a"
            fontWeight="600"
            opacity=".85"
          >
            <textPath href={`#${botArcId}`} startOffset="50%" textAnchor="middle">
              CÔNG AN NHÂN DÂN VIỆT NAM
            </textPath>
          </text>
        </>
      )}

      {/* Tia sao */}
      <g className="cand-rays" opacity=".25">
        {Array.from({ length: RAYS }, (_, i) => (
          <line
            key={i}
            x1="100"
            y1="48"
            x2="100"
            y2="58"
            stroke="#fed42a"
            strokeWidth="1"
            transform={`rotate(${i * (360 / RAYS)} 100 100)`}
          />
        ))}
      </g>

      {/* Ngôi sao 5 cánh */}
      <g className="cand-star" filter="url(#ce-shadow)">
        <path
          d="M 100 56 L 110.7 88.4 L 144.7 88.4 L 117.0 108.5 L 127.7 141.0 L 100 121.0 L 72.3 141.0 L 83.0 108.5 L 55.3 88.4 L 89.3 88.4 Z"
          fill="url(#ce-gold)"
          stroke="#7a0712"
          strokeWidth=".8"
        />
        <path d="M 100 56 L 110.7 88.4 L 144.7 88.4 L 117.0 108.5 L 100 92 Z" fill="#fff" opacity=".18" />
      </g>

      {/* Nhành nguyệt quế */}
      <g opacity=".5" stroke="#fed42a" fill="none" strokeWidth=".7" strokeLinecap="round">
        <path d="M 52 130 q 8 8 18 6" />
        <path d="M 50 134 q 4 6 12 7" />
        <path d="M 148 130 q -8 8 -18 6" />
        <path d="M 150 134 q -4 6 -12 7" />
      </g>
    </svg>
  );
}
