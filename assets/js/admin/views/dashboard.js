/** ダッシュボード */
import { card, esc, fmtDate, pageHeader, state } from '../core.js';

export function renderDashboard(view) {
  const S = state.S;
  const stats = [
    ['実績', S.data.projects?.length || 0, 'projects'],
    ['ブログ記事', S.data.posts?.length || 0, 'posts'],
    ['未読メッセージ', S.messages.filter(m => !m.read).length, 'messages'],
    ['購読者', S.subscribers.length, 'subscribers'],
    ['会員ユーザー', S.users.length, 'users'],
    ['履歴書DL', S.downloads.length, 'downloads'],
  ];
  const recent = S.messages.slice(0, 5).map(m => `
    <a href="#messages" class="block py-3">
      <p class="flex justify-between text-sm"><b class="${m.read ? '' : 'text-brand-600'}">${esc(m.name)}</b><span class="text-xs text-slate-500">${fmtDate(m.date)}</span></p>
      <p class="truncate text-sm text-slate-500">${esc(m.subject)} — ${esc(m.message)}</p>
    </a>`).join('') || '<p class="py-3 text-sm text-slate-500">まだありません</p>';

  const warn = S.writable ? '' : `<div class="mb-6 rounded-xl border border-rose-500/40 bg-rose-500/10 p-4 text-sm text-rose-700 dark:text-rose-300">⚠️ <b>data フォルダに書き込めません。</b> 保存・会員登録が失敗します。FTP で data フォルダの権限を 755 (だめなら 775) にしてください。</div>`;
  view.innerHTML = pageHeader('ダッシュボード', 'サイトの概要') + warn
    + `<div class="grid grid-cols-2 gap-4 md:grid-cols-3">${stats.map(([l, v, t]) => `<a href="#${t}" class="card block p-5 transition hover:border-brand-400"><p class="text-3xl font-extrabold text-slate-900 dark:text-white">${v}</p><p class="mt-1 text-xs text-slate-500">${l}</p></a>`).join('')}</div>
    <div class="mt-8 grid gap-6 lg:grid-cols-3">
      ${card(`<h3 class="font-bold text-slate-900 dark:text-white">最近のメッセージ</h3><div class="mt-4 divide-y divide-slate-200 dark:divide-white/10">${recent}</div>`)}
      ${card(`<h3 class="font-bold text-slate-900 dark:text-white">最近の履歴書ダウンロード</h3><div class="mt-4 divide-y divide-slate-200 dark:divide-white/10">${S.downloads.slice(0, 5).map(d => `<a href="#downloads" class="flex justify-between py-3 text-sm"><span><b>${esc(d.name)}</b> <span class="text-slate-500">${esc(d.company || '')}</span></span><span class="text-xs text-slate-500">${fmtDate(d.date)}</span></a>`).join('') || '<p class="py-3 text-sm text-slate-500">まだありません</p>'}</div>`)}
      ${card(`<h3 class="font-bold text-slate-900 dark:text-white">クイック操作</h3><div class="mt-4 grid gap-2">
        <a class="btn-ghost justify-start" href="#posts">✍️ ブログ記事を書く</a>
        <a class="btn-ghost justify-start" href="#projects">🚀 実績を追加</a>
        <a class="btn-ghost justify-start" href="#profile">📄 履歴書PDFを更新</a>
        <a class="btn-ghost justify-start" href="#settings">🧩 セクションの表示/並び順</a>
        <a class="btn-ghost justify-start" href="#mail">✉️ メール設定 / テスト送信</a></div>`)}
    </div>`;
}
