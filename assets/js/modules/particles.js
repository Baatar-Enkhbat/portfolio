/** Hero 背景のパーティクルネットワーク (canvas[data-particles]) */
import { $, isDark, reducedMotion } from './utils.js';

const CONFIG = { density: 16000, max: 90, linkDist: 130, speed: 0.35, mouseRadius: 120 };

export function initParticles() {
  const cv = $('canvas[data-particles]');
  if (!cv || reducedMotion()) return;
  const ctx = cv.getContext('2d');
  const dpr = Math.min(2, devicePixelRatio || 1);
  let W = 0, H = 0, pts = [], raf = 0, visible = true;
  let mouse = { x: -999, y: -999 };
  let rgb = '';
  const setColor = () => { rgb = isDark() ? '56,189,248' : '2,132,199'; };

  const resize = () => {
    W = cv.clientWidth; H = cv.clientHeight;
    cv.width = W * dpr; cv.height = H * dpr;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    const n = Math.min(CONFIG.max, Math.floor((W * H) / CONFIG.density));
    pts = Array.from({ length: n }, () => ({
      x: Math.random() * W, y: Math.random() * H,
      vx: (Math.random() - 0.5) * CONFIG.speed, vy: (Math.random() - 0.5) * CONFIG.speed,
      r: Math.random() * 1.6 + 0.6,
    }));
  };

  const draw = () => {
    ctx.clearRect(0, 0, W, H);
    for (const p of pts) {
      p.x += p.vx; p.y += p.vy;
      if (p.x < 0 || p.x > W) p.vx *= -1;
      if (p.y < 0 || p.y > H) p.vy *= -1;
      const dx = p.x - mouse.x, dy = p.y - mouse.y, d = Math.hypot(dx, dy);
      if (d < CONFIG.mouseRadius && d > 0) { p.x += (dx / d) * 1.2; p.y += (dy / d) * 1.2; }
      ctx.beginPath(); ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
      ctx.fillStyle = `rgba(${rgb},.7)`; ctx.fill();
    }
    for (let i = 0; i < pts.length; i++) {
      for (let j = i + 1; j < pts.length; j++) {
        const a = pts[i], b = pts[j], d = Math.hypot(a.x - b.x, a.y - b.y);
        if (d < CONFIG.linkDist) {
          ctx.strokeStyle = `rgba(${rgb},${(1 - d / CONFIG.linkDist) * 0.25})`;
          ctx.beginPath(); ctx.moveTo(a.x, a.y); ctx.lineTo(b.x, b.y); ctx.stroke();
        }
      }
    }
    raf = visible ? requestAnimationFrame(draw) : 0;
  };

  setColor(); resize(); draw();
  new ResizeObserver(resize).observe(cv);
  addEventListener('themechange', setColor);
  const host = cv.parentElement;
  host.addEventListener('pointermove', e => { const r = cv.getBoundingClientRect(); mouse = { x: e.clientX - r.left, y: e.clientY - r.top }; });
  host.addEventListener('pointerleave', () => { mouse = { x: -999, y: -999 }; });
  // 画面外では停止して省電力
  new IntersectionObserver(([e]) => { visible = e.isIntersecting; if (visible && !raf) draw(); }).observe(cv);
}
