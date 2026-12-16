/**
 * 管理画面のエントリーポイント (ハッシュルーティング)
 * 新しいページ: views/ にファイルを作り ROUTES に追加 + admin/index.php の $tabs に追加
 */
import { $, $$, api, esc, setDirty, state } from './core.js';
import { renderObject, renderList } from './views/content.js';
import { renderDashboard } from './views/dashboard.js';
import { renderMessages, renderSubscribers, renderComments, renderUsers, renderDownloads, updateBadges } from './views/community.js';
import { renderMail, renderBackup, renderAccount } from './views/system.js';

const view = $('#view');
const ROUTES = {
  dashboard: renderDashboard,
  messages: renderMessages,
  subscribers: renderSubscribers,
  comments: renderComments,
  users: renderUsers,
  downloads: renderDownloads,
  account: renderAccount,
  mail: renderMail,
  backup: v => renderBackup(v, load),
};
let current = 'dashboard';

function route() {
  const tab = location.hash.slice(1) || 'dashboard';
  if (state.dirty && tab !== current && !confirm('保存していない変更があります。移動しますか？')) {
    history.replaceState(null, '', `#${current}`);
    return;
  }
  setDirty(false);
  current = tab;
  $$('[data-tab]').forEach(a => a.toggleAttribute('aria-current', a.dataset.tab === tab));
  $('#page-title').textContent = window.TABS[tab] ?? '';
  $('#sidebar').classList.add('max-lg:-translate-x-full');

  const schema = state.S.schema[tab];
  if (ROUTES[tab]) ROUTES[tab](view);
  else if (schema) (schema.kind === 'list' ? renderList : renderObject)(view, tab);
  else renderDashboard(view);
  scrollTo(0, 0);
}

async function load() {
  try {
    state.S = await api('load');
    updateBadges();
    route();
  } catch (e) {
    view.innerHTML = `<p class="text-rose-600">${esc(e.message)}</p>`;
  }
}

addEventListener('hashchange', route);
addEventListener('beforeunload', e => { if (state.dirty) e.preventDefault(); });
$('#side-toggle').addEventListener('click', () => $('#sidebar').classList.toggle('max-lg:-translate-x-full'));
$$('[data-theme-toggle]').forEach(b => b.addEventListener('click', () => {
  const dark = document.documentElement.classList.toggle('dark');
  try { localStorage.setItem('theme', dark ? 'dark' : 'light'); } catch {}
}));
load();
