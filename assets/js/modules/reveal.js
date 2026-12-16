/** スクロール表示アニメーション / スキルバー / 数字カウントアップ */
import { $$, reducedMotion } from './utils.js';

export function countUp(el) {
  const to = Number(el.dataset.count);
  if (reducedMotion()) { el.textContent = to; return; }
  const start = performance.now(), dur = 1400;
  const step = now => {
    const p = Math.min(1, (now - start) / dur);
    el.textContent = Math.round(to * (1 - (1 - p) ** 3));
    if (p < 1) requestAnimationFrame(step);
  };
  requestAnimationFrame(step);
}

export function fillBars(root) {
  $$('.bar-fill', root).forEach(b => { b.style.width = `${b.dataset.width}%`; });
}

export function initReveal() {
  const io = new IntersectionObserver(entries => entries.forEach(({ isIntersecting, target }) => {
    if (!isIntersecting) return;
    target.classList.add('in');
    fillBars(target);
    $$('[data-count]', target).forEach(countUp);
    if (target.matches('[data-count]')) countUp(target);
    io.unobserve(target);
  }), { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

  $$('.reveal').forEach((el, i) => { el.style.transitionDelay = `${(i % 4) * 70}ms`; io.observe(el); });
  $$('[data-count]').filter(el => !el.closest('.reveal')).forEach(el => io.observe(el));
}
