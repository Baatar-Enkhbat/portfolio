/** メッセージ / 購読者 / コメント / ユーザー */
import { $, $$, API, api, bindDelete, card, esc, fmtDate, pageHeader, state, table, toast } from '../core.js';

export function updateBadges() {
  const n = state.S.messages.filter(m => !m.read).length;
  const b = $('[data-badge="messages"]');
  b.textContent = n;
  b.classList.toggle('hidden', !n);
}

export function renderMessages(view) {
  const S = state.S;
  view.innerHTML = pageHeader('メッセージ', `${S.messages.length} 件 (お問い合わせフォーム)`) + '<div class="grid gap-3" data-msgs></div>';
  const box = $('[data-msgs]', view);
  if (!S.messages.length) box.innerHTML = card('<p class="text-center text-sm text-slate-500">メッセージはありません</p>');
  for (const m of S.messages) {
    const el = document.createElement('div');
    el.className = `card p-5 ${m.read ? '' : 'border-l-4 border-l-brand-500!'}`;
    el.innerHTML = `
      <div class="flex flex-wrap items-start justify-between gap-2">
        <div><p class="font-bold text-slate-900 dark:text-white">${esc(m.subject)}</p><p class="text-sm text-slate-500">${esc(m.name)} &lt;${esc(m.email)}&gt; · ${fmtDate(m.date)}</p></div>
        <div class="flex gap-2">
          <a class="btn-ghost btn-sm" href="mailto:${esc(m.email)}?subject=${encodeURIComponent('Re: ' + m.subject)}">返信</a>
          <button class="btn-ghost btn-sm" data-read>${m.read ? '未読にする' : '既読にする'}</button>
          <button class="btn-danger btn-sm" data-del>削除</button>
        </div>
      </div>
      <p class="mt-3 text-sm whitespace-pre-line">${esc(m.message)}</p>`;
    $('[data-read]', el).addEventListener('click', async () => {
      try { await api('message_read', { id: m.id, read: !m.read }); m.read = !m.read; updateBadges(); renderMessages(view); }
      catch (e) { toast(e.message, false); }
    });
    $('[data-del]', el).addEventListener('click', async () => {
      if (!confirm('削除しますか？')) return;
      try { await api('message_delete', { id: m.id }); S.messages = S.messages.filter(x => x !== m); updateBadges(); renderMessages(view); toast('削除しました'); }
      catch (e) { toast(e.message, false); }
    });
    box.append(el);
  }
}

export function renderSubscribers(view) {
  const S = state.S;
  view.innerHTML = pageHeader('購読者', `${S.subscribers.length} 名`, `<a class="btn-ghost" href="${API}?action=export_subscribers">CSVエクスポート</a>`)
    + table(['メール', '登録日', ''], S.subscribers.map(s => `<tr>
        <td class="px-5 py-3">${esc(s.email)}</td><td class="px-5 py-3 text-slate-500">${fmtDate(s.date)}</td>
        <td class="px-5 py-3 text-right"><button class="text-rose-600 hover:underline" data-id="${esc(s.id)}" data-del>削除</button></td></tr>`).join(''));
  bindDelete('[data-del]', 'subscriber_delete', 'subscribers', () => renderSubscribers(view));
}

export function renderComments(view) {
  const S = state.S;
  const postTitle = id => S.data.posts?.find(p => p.id === id)?.title || '(削除された記事)';
  view.innerHTML = pageHeader('コメント', `${S.comments.length} 件`)
    + table(['記事', 'ユーザー', 'コメント', '日時', ''], S.comments.map(c => `<tr>
        <td class="px-5 py-3 font-medium">${esc(postTitle(c.post))}</td><td class="px-5 py-3">${esc(c.name)}</td>
        <td class="max-w-xs px-5 py-3 text-slate-500">${esc(c.body)}</td><td class="px-5 py-3 whitespace-nowrap text-slate-500">${fmtDate(c.date)}</td>
        <td class="px-5 py-3 text-right"><button class="text-rose-600 hover:underline" data-id="${esc(c.id)}" data-del>削除</button></td></tr>`).join(''));
  bindDelete('[data-del]', 'comment_delete', 'comments', () => renderComments(view));
}

export function renderUsers(view) {
  const S = state.S;
  view.innerHTML = pageHeader('会員ユーザー', `${S.users.length} 名 · 会員は履歴書ダウンロード・会員限定記事・コメントが利用できます`)
    + table(['名前', 'メール', '会社', '履歴書DL', '登録日', ''], S.users.map(u => `<tr>
        <td class="px-5 py-3 font-medium">${esc(u.name)}</td>
        <td class="px-5 py-3"><a class="hover:text-brand-600" href="mailto:${esc(u.email)}">${esc(u.email)}</a></td>
        <td class="px-5 py-3 text-slate-500">${esc(u.company || '—')}</td>
        <td class="px-5 py-3">${u.downloads ? `<span class="chip text-emerald-600!">${u.downloads} 回</span>` : '<span class="text-slate-400">—</span>'}</td>
        <td class="px-5 py-3 whitespace-nowrap text-slate-500">${fmtDate(u.created)}</td>
        <td class="px-5 py-3 text-right whitespace-nowrap">
          <button class="mr-3 text-brand-600 hover:underline" data-reset="${esc(u.id)}">仮パスワード発行</button>
          <button class="text-rose-600 hover:underline" data-id="${esc(u.id)}" data-del>削除</button>
        </td></tr>`).join(''))
    + '<p class="mt-3 text-xs text-slate-500">会員がパスワードを忘れた場合は「仮パスワード発行」→ 表示されたパスワードをメール等で伝えてください。ログイン後にアカウント設定で変更できます。</p>';
  $$('[data-reset]', view).forEach(b => b.addEventListener('click', async () => {
    const u = S.users.find(x => x.id === b.dataset.reset);
    if (!confirm(`${u.name} さんの仮パスワードを発行しますか？ (現在のパスワードは使えなくなります)`)) return;
    try {
      const r = await api('user_reset', { id: u.id });
      prompt(`${u.name} さん (${u.email}) の仮パスワード — コピーして伝えてください`, r.temp);
    } catch (e) { toast(e.message, false); }
  }));
  bindDelete('[data-del]', 'user_delete', 'users', () => renderUsers(view));
}

export function renderDownloads(view) {
  const S = state.S;
  const companies = new Set(S.downloads.map(d => d.company).filter(Boolean));
  view.innerHTML = pageHeader('履歴書ダウンロード履歴', `${S.downloads.length} 回 · ${companies.size} 社 — 誰が履歴書を見たか確認できます`)
    + table(['日時', '名前', 'メール', '会社', ''], S.downloads.map(d => `<tr>
        <td class="px-5 py-3 whitespace-nowrap text-slate-500">${fmtDate(d.date)}</td>
        <td class="px-5 py-3 font-medium">${esc(d.name)}</td>
        <td class="px-5 py-3"><a class="hover:text-brand-600" href="mailto:${esc(d.email)}">${esc(d.email)}</a></td>
        <td class="px-5 py-3">${esc(d.company || '—')}</td>
        <td class="px-5 py-3 text-right"><button class="text-rose-600 hover:underline" data-id="${esc(d.id)}" data-del>削除</button></td></tr>`).join(''));
  bindDelete('[data-del]', 'download_delete', 'downloads', () => renderDownloads(view));
}
