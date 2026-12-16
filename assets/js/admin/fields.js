/**
 * スキーマ (admin/schema.php) からフォーム部品を生成する。
 * 新しい type を作るときは RENDERERS に関数を1つ追加するだけ。
 * 各レンダラーは (wrap, field, value, set) を受け取り、値が変わったら set(newValue) を呼ぶ。
 */
import { $, api, esc, fileUrl, setDirty, toast } from './core.js';

const uid = () => 'f' + Math.random().toString(36).slice(2, 9);
const label = (f, id) => `<label class="label" for="${id}">${esc(f.label)}</label>`;
const FULL_WIDTH = new Set(['textarea', 'markdown', 'tags', 'image', 'file', 'sections']);

const RENDERERS = {
  text(wrap, f, v, set, id, type = 'text') {
    wrap.innerHTML = label(f, id) + `<input id="${id}" type="${type}" class="input" value="${esc(v)}" placeholder="${esc(f.placeholder || '')}">`;
    $('input', wrap).addEventListener('input', e => set(type === 'number' ? Number(e.target.value) : e.target.value));
  },
  number: (w, f, v, s, id) => RENDERERS.text(w, f, v, s, id, 'number'),
  url: (w, f, v, s, id) => RENDERERS.text(w, f, v, s, id, 'url'),
  date: (w, f, v, s, id) => RENDERERS.text(w, f, v, s, id, 'date'),

  textarea(wrap, f, v, set, id) {
    wrap.innerHTML = label(f, id) + `<textarea id="${id}" class="input field-sizing-content min-h-20" rows="${f.rows || 3}">${esc(v)}</textarea>`;
    $('textarea', wrap).addEventListener('input', e => set(e.target.value));
  },

  markdown(wrap, f, v, set, id) {
    wrap.innerHTML = label(f, id)
      + `<textarea id="${id}" class="input min-h-80 font-mono text-[13px]">${esc(v)}</textarea>`
      + '<p class="mt-1 text-xs text-slate-500"># 見出し / **太字** / `code` / - リスト / ```コード``` / [リンク](https://…) — HTMLも使用可</p>';
    $('textarea', wrap).addEventListener('input', e => set(e.target.value));
  },

  bool(wrap, f, v, set) {
    wrap.innerHTML = `<label class="flex cursor-pointer items-center gap-3 pt-6 text-sm font-medium">
      <input type="checkbox" class="peer sr-only" ${v ? 'checked' : ''}>
      <span class="relative h-6 w-11 rounded-full bg-slate-300 transition after:absolute after:top-0.5 after:left-0.5 after:size-5 after:rounded-full after:bg-white after:transition peer-checked:bg-brand-500 peer-checked:after:translate-x-5 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400 dark:bg-white/15"></span>${esc(f.label)}</label>`;
    $('input', wrap).addEventListener('change', e => set(e.target.checked));
  },

  range(wrap, f, v, set, id) {
    const n = Number(v) || 0;
    wrap.innerHTML = `<label class="label" for="${id}">${esc(f.label)}: <b class="font-mono text-brand-600">${n}</b></label><input id="${id}" type="range" min="0" max="100" value="${n}" class="w-full accent-sky-500">`;
    $('input', wrap).addEventListener('input', e => { $('b', wrap).textContent = e.target.value; set(Number(e.target.value)); });
  },

  select(wrap, f, v, set, id) {
    wrap.innerHTML = label(f, id) + `<select id="${id}" class="input">${f.options.map((o, i) => `<option value="${esc(o)}" ${o === v ? 'selected' : ''}>${esc(f.optionLabels?.[i] || o)}</option>`).join('')}</select>`;
    $('select', wrap).addEventListener('change', e => set(e.target.value));
  },

  tags(wrap, f, v, set, id) {
    const tags = Array.isArray(v) ? [...v] : [];
    wrap.innerHTML = label(f, id) + `<div class="input flex min-h-11 flex-wrap items-center gap-1.5 py-1.5!"><span data-chips class="contents"></span><input id="${id}" class="min-w-32 flex-1 bg-transparent py-1 outline-hidden" placeholder="入力して Enter"></div>`;
    const chips = $('[data-chips]', wrap), input = $('input', wrap);
    const draw = () => { chips.innerHTML = tags.map((t, i) => `<span class="chip gap-1">${esc(t)}<button type="button" data-i="${i}" class="text-slate-400 hover:text-rose-500" aria-label="削除">×</button></span>`).join(''); };
    const commit = () => { set([...tags]); draw(); };
    const add = () => { input.value.split(/[,、]/).map(s => s.trim()).filter(Boolean).forEach(t => tags.includes(t) || tags.push(t)); input.value = ''; commit(); };
    input.addEventListener('keydown', e => {
      if (e.isComposing) return; // 日本語変換中の Enter は無視
      if (e.key === 'Enter' || e.key === ',') { e.preventDefault(); add(); }
      else if (e.key === 'Backspace' && !input.value && tags.length) { tags.pop(); commit(); }
    });
    input.addEventListener('blur', () => input.value && add());
    chips.addEventListener('click', e => { const b = e.target.closest('button'); if (b) { tags.splice(Number(b.dataset.i), 1); commit(); } });
    draw();
  },

  image: (w, f, v, s, id) => RENDERERS.file(w, f, v, s, id, true),
  file(wrap, f, v, set, id, isImage = false) {
    const preview = p => (p ? `<img src="${esc(fileUrl(p))}" alt="" class="size-full object-cover">` : '');
    wrap.innerHTML = label(f, id) + `<div class="flex flex-wrap items-center gap-3">
      ${isImage ? `<div class="h-16 w-24 shrink-0 overflow-hidden rounded-lg border border-slate-200 bg-slate-100 dark:border-white/10 dark:bg-white/5" data-prev>${preview(v)}</div>` : ''}
      <input id="${id}" class="input flex-1" value="${esc(v)}" placeholder="uploads/… または https://…">
      <label class="btn-ghost cursor-pointer px-3!">アップロード<input type="file" class="hidden" accept="${f.accept || (isImage ? 'image/*' : '*')}"></label>
      ${!isImage && v ? `<a class="text-sm font-semibold text-brand-600" href="${esc(fileUrl(v))}" target="_blank">開く</a>` : ''}
    </div>`;
    const text = $(`#${id}`, wrap), prev = $('[data-prev]', wrap);
    const update = p => { text.value = p; if (prev) prev.innerHTML = preview(p); set(p); };
    text.addEventListener('change', e => update(e.target.value.trim()));
    $('input[type=file]', wrap).addEventListener('change', async e => {
      const file = e.target.files[0];
      if (!file) return;
      const fd = new FormData();
      fd.append('file', file);
      if (f.private) fd.append('private', '1');
      try { const r = await api('upload', fd, true); update(r.path); toast('アップロードしました'); }
      catch (err) { toast(err.message, false); }
      e.target.value = '';
    });
  },

  /** トップページのセクション: 表示/非表示 + ↑↓ 並び替え */
  sections(wrap, f, v, set) {
    const labels = f.options || {};
    let rows = Array.isArray(v) && v.length ? v.map(r => ({ ...r })) : Object.keys(labels).map(key => ({ key, enabled: true }));
    Object.keys(labels).forEach(k => rows.some(r => r.key === k) || rows.push({ key: k, enabled: true }));
    const draw = () => {
      wrap.innerHTML = `<p class="label">${esc(f.label)}</p><ol class="grid gap-2">${rows.map((r, i) => `
        <li class="flex items-center gap-3 rounded-xl border border-slate-200 px-4 py-2.5 dark:border-white/10 ${r.enabled ? '' : 'opacity-50'}">
          <span class="font-mono text-xs text-slate-400">${String(i + 1).padStart(2, '0')}</span>
          <label class="flex flex-1 cursor-pointer items-center gap-2 text-sm font-medium"><input type="checkbox" data-i="${i}" class="size-4 accent-sky-500" ${r.enabled ? 'checked' : ''}>${esc(labels[r.key] || r.key)} <span class="chip">${esc(r.key)}</span></label>
          <button type="button" class="icon-btn size-8!" data-up="${i}" ${i === 0 ? 'disabled' : ''} aria-label="上へ">↑</button>
          <button type="button" class="icon-btn size-8!" data-down="${i}" ${i === rows.length - 1 ? 'disabled' : ''} aria-label="下へ">↓</button>
        </li>`).join('')}</ol>`;
    };
    const commit = () => { set(rows.map(r => ({ ...r }))); draw(); };
    wrap.addEventListener('change', e => { const i = e.target.dataset.i; if (i !== undefined) { rows[i].enabled = e.target.checked; commit(); } });
    wrap.addEventListener('click', e => {
      const up = e.target.closest('[data-up]'), down = e.target.closest('[data-down]');
      if (up) { const i = Number(up.dataset.up); [rows[i - 1], rows[i]] = [rows[i], rows[i - 1]]; commit(); }
      if (down) { const i = Number(down.dataset.down); [rows[i + 1], rows[i]] = [rows[i], rows[i + 1]]; commit(); }
    });
    if (!Array.isArray(v) || !v.length) set(rows.map(r => ({ ...r })), true);
    draw();
  },
};

/** 1フィールドを描画。obj[f.key] に双方向バインド */
export function renderField(f, obj) {
  const wrap = document.createElement('div');
  if (FULL_WIDTH.has(f.type)) wrap.className = 'sm:col-span-2';
  if (f.type === 'select' && obj[f.key] == null) obj[f.key] = f.options[0];
  const set = (val, silent = false) => {
    obj[f.key] = val;
    if (!silent) { setDirty(true); wrap.dispatchEvent(new CustomEvent('fieldchange', { bubbles: true })); }
  };
  (RENDERERS[f.type] || RENDERERS.text)(wrap, f, obj[f.key], set, uid());
  return wrap;
}

export function renderFields(fields, obj) {
  const grid = document.createElement('div');
  grid.className = 'grid gap-5 sm:grid-cols-2';
  fields.forEach(f => grid.append(renderField(f, obj)));
  return grid;
}

/** 新規項目の初期値 */
export function emptyItem(fields) {
  const defaults = { tags: [], bool: false, range: 50, number: 0, date: new Date().toISOString().slice(0, 10) };
  return Object.fromEntries(fields.map(f => [f.key, f.type === 'select' ? f.options[0] : structuredClone(defaults[f.type] ?? '')]));
}
