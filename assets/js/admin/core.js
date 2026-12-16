/** 管理画面の共通処理: API通信 / 状態 / トースト / HTML エスケープ */
export const $ = (s, el = document) => el.querySelector(s);
export const $$ = (s, el = document) => [...el.querySelectorAll(s)];

const CSRF = $('meta[name=csrf]').content;
export const BASE = $('meta[name=base]').content;
export const API = `${BASE}/admin/api.php`;

/** 読み込んだ全データ (data.json, メッセージ, ユーザー …) */
export const state = { S: null, dirty: false };

export const esc = v => String(v ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);
export const fileUrl = p => (!p ? '' : /^https?:\/\//.test(p) ? p : p.startsWith('data/private/') ? `${BASE}/download.php?f=resume` : `${BASE}/${p}`);
export const fmtDate = d => (d ? new Date(d).toLocaleString('ja-JP', { dateStyle: 'medium', timeStyle: 'short' }) : '');

export function toast(msg, ok = true) {
  const t = $('#toast');
  t.textContent = msg;
  t.classList.remove('bg-emerald-600', 'bg-rose-600');
  t.classList.add(ok ? 'bg-emerald-600' : 'bg-rose-600');
  t.style.opacity = '1';
  clearTimeout(t._h);
  t._h = setTimeout(() => { t.style.opacity = '0'; }, 2800);
}

/** api('load') → GET / api('save', {...}) → POST JSON / api('upload', FormData, true) */
export async function api(action, payload, isForm = false) {
  const res = await fetch(`${API}?action=${action}`, {
    method: payload === undefined ? 'GET' : 'POST',
    headers: { 'X-CSRF-Token': CSRF, ...(isForm ? {} : { 'Content-Type': 'application/json' }) },
    body: payload === undefined ? undefined : isForm ? payload : JSON.stringify(payload),
  });
  let data;
  try { data = await res.json(); } catch { data = { ok: false, error: `サーバーエラー (${res.status})` }; }
  if (!data.ok) throw new Error(data.error || 'エラー');
  return data;
}

export function setDirty(v) {
  state.dirty = v;
  $('[data-save]')?.classList.toggle('ring-2', v);
  $('[data-save]')?.classList.toggle('ring-amber-400', v);
}

/* ---------- 小さな UI ヘルパー ---------- */
export const card = (inner, cls = '') => `<div class="card p-5 sm:p-6 ${cls}">${inner}</div>`;

export const pageHeader = (title, desc = '', actions = '') => `
  <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
    <div><h2 class="text-2xl font-bold text-slate-900 dark:text-white">${title}</h2>${desc ? `<p class="mt-1 text-sm text-slate-500" data-desc>${desc}</p>` : ''}</div>
    <div class="flex flex-wrap gap-2">${actions}</div>
  </div>`;

export const table = (cols, rows) => `
  <div class="card overflow-x-auto"><table class="w-full text-left text-sm">
    <thead class="border-b border-slate-200 text-xs text-slate-500 uppercase dark:border-white/10"><tr>${cols.map(c => `<th class="px-5 py-3 font-semibold">${c}</th>`).join('')}</tr></thead>
    <tbody class="divide-y divide-slate-200 dark:divide-white/10">${rows || `<tr><td colspan="${cols.length}" class="px-5 py-8 text-center text-slate-500">データがありません</td></tr>`}</tbody>
  </table></div>`;

/** data-id を持つ削除ボタンを一括でバインド */
export function bindDelete(selector, action, listKey, rerender) {
  $$(selector).forEach(b => b.addEventListener('click', async () => {
    if (!confirm('削除しますか？')) return;
    try {
      await api(action, { id: b.dataset.id });
      state.S[listKey] = state.S[listKey].filter(x => x.id !== b.dataset.id);
      rerender();
      toast('削除しました');
    } catch (e) { toast(e.message, false); }
  }));
}
