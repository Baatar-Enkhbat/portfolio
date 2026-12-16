/** 月カレンダー: [data-calendar='["2026-11-02", …]'] (ブログ投稿日を点で表示) */
import { $, parseJSON } from './utils.js';

const pad = n => String(n).padStart(2, '0');

export function initCalendar() {
  const root = $('[data-calendar]');
  if (!root) return;
  const posts = new Set(parseJSON(root.dataset.calendar));
  const grid = $('[data-cal-grid]', root), title = $('[data-cal-title]', root);
  const today = new Date();
  let y = today.getFullYear(), m = today.getMonth();

  const render = () => {
    title.textContent = `${y}年 ${m + 1}月`;
    const first = new Date(y, m, 1).getDay();
    const days = new Date(y, m + 1, 0).getDate();
    const cells = Array.from({ length: first }, () => '<span></span>');
    for (let d = 1; d <= days; d++) {
      const key = `${y}-${pad(m + 1)}-${pad(d)}`, dow = (first + d - 1) % 7;
      const isToday = y === today.getFullYear() && m === today.getMonth() && d === today.getDate();
      const cls = [
        'cal-day relative grid aspect-square place-items-center rounded-lg transition hover:bg-slate-100 dark:hover:bg-white/5',
        isToday && 'today', posts.has(key) && 'has-post',
        !isToday && dow === 0 && 'text-rose-500', !isToday && dow === 6 && 'text-sky-500',
      ].filter(Boolean).join(' ');
      cells.push(`<span class="${cls}"${posts.has(key) ? ' title="ブログ投稿"' : ''}${isToday ? ' aria-current="date"' : ''}>${d}</span>`);
    }
    grid.innerHTML = cells.join('');
  };

  $('[data-cal-prev]', root).addEventListener('click', () => { if (--m < 0) { m = 11; y--; } render(); });
  $('[data-cal-next]', root).addEventListener('click', () => { if (++m > 11) { m = 0; y++; } render(); });
  render();
}
