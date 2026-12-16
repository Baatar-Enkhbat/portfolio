/** コンテンツ編集: object 型 (プロフィール等) と list 型 (スキル・実績・ブログ等) */
import { $, api, esc, BASE, pageHeader, setDirty, state, toast } from '../core.js';
import { renderFields, emptyItem } from '../fields.js';

async function save(name, value, after) {
  const btn = $('[data-save]');
  btn.disabled = true;
  btn.textContent = '保存中…';
  try {
    const r = await api('save', { section: name, value });
    state.S.data[name] = r.value;
    setDirty(false);
    toast('保存しました ✓');
    after?.();
  } catch (e) { toast(e.message, false); }
  finally { const b = $('[data-save]'); if (b) { b.disabled = false; b.textContent = '保存'; } }
}

export function renderObject(view, name) {
  const sc = state.S.schema[name];
  const work = structuredClone(state.S.data[name] || {});
  view.innerHTML = pageHeader(sc.label, `data.json の「${name}」を編集します`, '<button class="btn-primary" data-save>保存</button>')
    + '<div class="card p-5 sm:p-6" data-form></div>';
  $('[data-form]', view).append(renderFields(sc.fields, work));
  setDirty(false);
  $('[data-save]').addEventListener('click', () => save(name, work));
}

export function renderList(view, name) {
  const sc = state.S.schema[name];
  const work = structuredClone(state.S.data[name] || []);
  const isPost = name === 'posts';
  view.innerHTML = pageHeader(sc.label, '', '<button class="btn-ghost" data-add>＋ 追加</button><button class="btn-primary" data-save>保存</button>')
    + '<div class="grid gap-3" data-list></div>';
  const list = $('[data-list]', view);

  const badge = item => isPost
    ? (item.published ? '<span class="chip text-emerald-600!">公開</span>' : '<span class="chip text-amber-600!">下書き</span>')
    : name === 'skills' ? `<span class="chip">${Number(item.level) || 0}%</span>`
    : item.category ? `<span class="chip">${esc(item.category)}</span>` : '';

  const move = (from, to) => { [work[from], work[to]] = [work[to], work[from]]; setDirty(true); draw(to); };

  function draw(openIdx = -1) {
    list.innerHTML = work.length ? '' : '<p class="card p-8 text-center text-sm text-slate-500">まだありません。「＋ 追加」から作成してください。</p>';
    work.forEach((item, i) => {
      const d = document.createElement('details');
      d.className = 'card overflow-hidden';
      d.open = i === openIdx;
      const title = () => esc(item[sc.title] || '(無題)');
      d.innerHTML = `
        <summary class="flex cursor-pointer list-none items-center gap-3 px-5 py-4">
          <span class="font-mono text-xs text-slate-400">${String(i + 1).padStart(2, '0')}</span>
          <span class="flex-1 truncate font-semibold text-slate-900 dark:text-white" data-title>${title()}</span>
          <span data-badge>${badge(item)}</span>
          <span class="flex gap-1">
            <button type="button" class="icon-btn size-8!" data-up title="上へ" ${i === 0 ? 'disabled' : ''}>↑</button>
            <button type="button" class="icon-btn size-8!" data-down title="下へ" ${i === work.length - 1 ? 'disabled' : ''}>↓</button>
            <button type="button" class="icon-btn size-8! hover:border-rose-400! hover:text-rose-500!" data-del title="削除">✕</button>
          </span>
        </summary>
        <div class="border-t border-slate-200 p-5 dark:border-white/10" data-body></div>`;
      const body = $('[data-body]', d);
      body.append(renderFields(sc.fields, item));
      if (isPost && item.slug) body.insertAdjacentHTML('beforeend', `<a class="mt-4 inline-block text-sm font-semibold text-brand-600" target="_blank" href="${BASE}/post.php?slug=${encodeURIComponent(item.slug)}">プレビュー (保存後) ↗</a>`);
      body.addEventListener('fieldchange', () => { $('[data-title]', d).innerHTML = title(); $('[data-badge]', d).innerHTML = badge(item); });
      $('[data-up]', d).addEventListener('click', e => { e.preventDefault(); move(i, i - 1); });
      $('[data-down]', d).addEventListener('click', e => { e.preventDefault(); move(i, i + 1); });
      $('[data-del]', d).addEventListener('click', e => {
        e.preventDefault();
        if (confirm(`「${item[sc.title] || '無題'}」を削除しますか？`)) { work.splice(i, 1); setDirty(true); draw(); }
      });
      list.append(d);
    });
    $('[data-desc]', view)?.remove();
    $('h2', view).insertAdjacentHTML('afterend', `<p class="mt-1 text-sm text-slate-500" data-desc>${work.length} 件 · ↑↓ で並び替え · 変更後は「保存」を押してください</p>`);
  }

  $('[data-add]').addEventListener('click', () => {
    work.unshift(emptyItem(sc.fields));
    setDirty(true);
    draw(0);
    $('[data-list] input')?.focus();
  });
  $('[data-save]').addEventListener('click', () => save(name, work, () => renderList(view, name)));
  setDirty(false);
  draw();
}
