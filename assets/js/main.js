/**
 * フロントエンドのエントリーポイント (ES Modules / ビルド不要)
 * 機能ごとに modules/*.js に分かれています。不要な機能は import を消すだけでOK。
 */
import { initTheme } from './modules/theme.js';
import { initNavbar } from './modules/navbar.js';
import { initReveal } from './modules/reveal.js';
import { initTyped } from './modules/typed.js';
import { initParticles } from './modules/particles.js';
import { initClock } from './modules/clock.js';
import { initCalendar } from './modules/calendar.js';
import { initFilters } from './modules/filters.js';
import { initForms } from './modules/forms.js';

for (const init of [initTheme, initNavbar, initReveal, initTyped, initParticles, initClock, initCalendar, initFilters, initForms]) {
  try { init(); } catch (err) { console.error(`[${init.name}]`, err); }
}
