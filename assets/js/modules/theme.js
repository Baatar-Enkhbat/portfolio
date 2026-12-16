/** ダーク / ライト切替 (View Transitions API 対応ブラウザではフェード) */
import { $$, isDark } from './utils.js';

export function setTheme(dark) {
  const apply = () => {
    document.documentElement.classList.toggle('dark', dark);
    try { localStorage.setItem('theme', dark ? 'dark' : 'light'); } catch {}
    window.dispatchEvent(new CustomEvent('themechange', { detail: { dark } }));
  };
  document.startViewTransition ? document.startViewTransition(apply) : apply();
}

export function initTheme() {
  $$('[data-theme-toggle]').forEach(btn => btn.addEventListener('click', () => setTheme(!isDark())));
}
