/** ライブ時計: [data-clock="Asia/Tokyo"] */
import { $ } from './utils.js';

export function initClock() {
  const el = $('[data-clock]');
  if (!el) return;
  const timeZone = el.dataset.clock || 'Asia/Tokyo';
  const fTime = new Intl.DateTimeFormat('ja-JP', { timeZone, hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23' });
  const fDate = new Intl.DateTimeFormat('ja-JP', { timeZone, dateStyle: 'full' });
  const tz = new Intl.DateTimeFormat('en-US', { timeZone, timeZoneName: 'short' }).formatToParts().find(p => p.type === 'timeZoneName')?.value;
  const tzEl = $('[data-clock-tz]');
  if (tz && tzEl) tzEl.textContent = tz === 'GMT+9' && timeZone === 'Asia/Tokyo' ? 'JST' : tz;

  const update = () => {
    const now = new Date();
    const [h, m, s] = fTime.format(now).split(':');
    el.innerHTML = `${h}:${m}<span class="text-2xl text-slate-400">:${s}</span>`;
    $('[data-clock-date]').textContent = fDate.format(now);
  };
  update();
  setInterval(update, 1000);
}
