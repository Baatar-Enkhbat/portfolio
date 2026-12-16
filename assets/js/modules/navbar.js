/** ヘッダーの背景 / トップへ戻る / 現在地ハイライト / トースト */
import { $, $$ } from './utils.js';

export function initNavbar() {
  const bar = $('#topbar');
  const toTop = $('#to-top');
  const scrolledCls = ['bg-white/80', 'dark:bg-ink-950/80', 'backdrop-blur', 'border-slate-200', 'dark:border-white/10'];

  const onScroll = () => {
    bar?.classList.toggle('scrolled', scrollY > 10);
    scrolledCls.forEach(c => bar?.classList.toggle(c, scrollY > 10));
    if (toTop) {
      const show = scrollY > 600;
      toTop.style.opacity = show ? '1' : '0';
      toTop.style.pointerEvents = show ? 'auto' : 'none';
    }
  };
  addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  toTop?.addEventListener('click', () => scrollTo({ top: 0, behavior: 'smooth' }));

  // モバイルメニューのリンクを押したら閉じる
  $$('[data-close-popover]').forEach(a => a.addEventListener('click', () => a.closest('[popover]')?.hidePopover()));

  // スクロール位置に合わせてナビをハイライト
  const links = $$('[data-nav]');
  if (links.length) {
    const io = new IntersectionObserver(entries => entries.forEach(e => {
      if (e.isIntersecting) links.forEach(a => a.setAttribute('aria-current', String(a.dataset.nav === e.target.id)));
    }), { rootMargin: '-45% 0px -50% 0px' });
    links.forEach(a => { const s = document.getElementById(a.dataset.nav); if (s) io.observe(s); });
  }

  // フラッシュメッセージを自動で消す
  const toast = $('[data-toast]');
  if (toast) setTimeout(() => toast.animate([{ opacity: 1 }, { opacity: 0 }], { duration: 500 }).finished.then(() => toast.remove()), 3500);
}
