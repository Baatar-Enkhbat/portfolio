/** メール設定 (PHPMailer) / バックアップ */
import { $, $$, API, api, card, pageHeader, setDirty, state, toast } from '../core.js';
import { renderFields } from '../fields.js';

const MAIL_FIELDS = [
  { key: 'host', label: 'SMTPホスト (空欄なら PHP mail() を使用)', type: 'text', placeholder: 'smtp.gmail.com / mail.example.com' },
  { key: 'port', label: 'ポート', type: 'number' },
  { key: 'secure', label: '暗号化', type: 'select', options: ['tls', 'ssl', 'none'], optionLabels: ['TLS (587)', 'SSL (465)', 'なし'] },
  { key: 'user', label: 'SMTPユーザー名', type: 'text' },
  { key: 'pass', label: 'SMTPパスワード (Gmailはアプリパスワード)', type: 'text' },
  { key: 'from_email', label: '送信元メール', type: 'text' },
  { key: 'from_name', label: '送信者名', type: 'text' },
  { key: 'to_email', label: '通知先メール (お問い合わせの受信先)', type: 'text' },
  { key: 'autoreply', label: '送信者へ自動返信する', type: 'bool' },
];

export function renderMail(view) {
  const m = { host: '', port: 587, user: '', pass: '', secure: 'tls', from_email: '', from_name: '', to_email: '', autoreply: true, ...state.S.mail };
  view.innerHTML = pageHeader('メール設定 (PHPMailer)', 'お問い合わせ通知・自動返信・購読確認メールに使用します',
    '<button class="btn-ghost" data-test>テスト送信</button><button class="btn-primary" data-save>保存</button>') + '<div class="card p-5 sm:p-6" data-form></div>';
  $('[data-form]', view).append(renderFields(MAIL_FIELDS, m));
  $$('[data-form] input', view).filter(i => i.value === '********').forEach(i => { i.type = 'password'; });
  setDirty(false);

  $('[data-save]').addEventListener('click', async () => {
    try { await api('save_mail', m); state.S.mail = { ...m, pass: m.pass ? '********' : '' }; setDirty(false); toast('保存しました ✓'); }
    catch (e) { toast(e.message, false); }
  });
  $('[data-test]').addEventListener('click', async e => {
    if (state.dirty) return toast('先に保存してください', false);
    const b = e.currentTarget;
    b.disabled = true; b.textContent = '送信中…';
    try { toast((await api('test_mail', {})).message); } catch (er) { toast(er.message, false); }
    b.disabled = false; b.textContent = 'テスト送信';
  });
}

export function renderBackup(view, reload) {
  view.innerHTML = pageHeader('バックアップ / 復元', 'data.json (コンテンツ全体) のダウンロードと読み込み') + card(`
    <div class="grid gap-6 sm:grid-cols-2">
      <div><h3 class="font-bold text-slate-900 dark:text-white">ダウンロード</h3><p class="mt-1 text-sm text-slate-500">現在の data.json を保存します。</p>
        <a class="btn-primary mt-4" href="${API}?action=backup">data.json をダウンロード</a></div>
      <div><h3 class="font-bold text-slate-900 dark:text-white">復元</h3><p class="mt-1 text-sm text-slate-500">JSONファイルで上書きします (現在のデータは自動でバックアップされます)。</p>
        <label class="btn-ghost mt-4 cursor-pointer">JSONを選択<input type="file" accept=".json,application/json" class="hidden" data-import></label></div>
    </div>`);
  $('[data-import]', view).addEventListener('change', async e => {
    const f = e.target.files[0];
    if (!f) return;
    try {
      const data = JSON.parse(await f.text());
      if (!confirm('現在のコンテンツを上書きしますか？')) return;
      await api('import', { data });
      toast('復元しました');
      await reload();
    } catch (er) { toast(er.message || 'JSONが不正です', false); }
  });
}

export function renderAccount(view) {
  const a = state.S.admin || {};
  const form = { name: a.name || '', email: a.email || '', current: '', new: '' };
  const fields = [
    { key: 'name', label: '表示名', type: 'text' },
    { key: 'email', label: 'ログイン用メールアドレス', type: 'text' },
    { key: 'current', label: '現在のパスワード (必須)', type: 'text' },
    { key: 'new', label: '新しいパスワード (変更する場合のみ・10文字以上)', type: 'text' },
  ];
  view.innerHTML = pageHeader('管理者アカウント', '管理画面へのログイン情報 (会員ユーザーとは別管理です)', '<button class="btn-primary" data-save>保存</button>')
    + '<div class="card p-5 sm:p-6" data-form></div>'
    + card('<h3 class="font-bold text-slate-900 dark:text-white">パスワードを忘れたとき</h3><p class="mt-2 text-sm leading-relaxed text-slate-500">FTP / ファイルマネージャーで <code class="chip">data/reset-admin.txt</code> (中身は空でOK) を作成し、<code class="chip">/admin/login.php</code> を開くとパスワードを再設定できます。</p>', 'mt-6');
  $('[data-form]', view).append(renderFields(fields, form));
  $$('[data-form] input', view).slice(2).forEach(i => { i.type = 'password'; i.autocomplete = 'new-password'; });
  setDirty(false);
  $('[data-save]').addEventListener('click', async () => {
    try {
      await api('admin_account', form);
      state.S.admin = { ...a, name: form.name, email: form.email };
      setDirty(false);
      toast('保存しました ✓');
      renderAccount(view);
    } catch (e) { toast(e.message, false); }
  });
}
