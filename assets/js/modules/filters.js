/** カテゴリー絞り込み [data-filter-group] + 並び替え [data-sort] */
import { $, $$ } from './utils.js';
import { fillBars } from './reveal.js';

const SORTERS = {
  new: (a, b) => b.dataset.date.localeCompare(a.dataset.date),
  old: (a, b) => a.dataset.date.localeCompare(b.dataset.date),
  title: (a, b) => a.dataset.title.localeCompare(b.dataset.title, 'ja'),
  featured: (a, b) => (b.dataset.featured - a.dataset.featured) || b.dataset.date.localeCompare(a.dataset.date),
};

export function initFilters() {
  $$('[data-filter-group]').forEach(group => {
    const name = group.dataset.filterGroup;
    const wrap = $(`[data-filter-items="${name}"]`);
    const empty = $(`[data-empty="${name}"]`);
    if (!wrap) return;

    group.addEventListener('click', e => {
      const btn = e.target.closest('[data-filter]');
      if (!btn) return;
      $$('[data-filter]', group).forEach(b => b.setAttribute('aria-pressed', String(b === btn)));
      const f = btn.dataset.filter;
      let shown = 0;
      for (const item of wrap.children) {
        const ok = f === '*' || item.dataset.cat === f;
        item.hidden = !ok;
        if (ok) { shown++; item.classList.add('in'); fillBars(item); }
      }
      empty?.classList.toggle('hidden', shown > 0);
    });
  });

  $$('[data-sort]').forEach(sel => {
    const wrap = $(`[data-filter-items="${sel.dataset.sort}"]`);
    const apply = () => wrap?.append(...[...wrap.children].sort(SORTERS[sel.value]));
    sel.addEventListener('change', apply);
    apply();
  });
}
