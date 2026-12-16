<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();
$me = current_admin();
$tabs = [
    'dashboard' => 'ダッシュボード', 'profile' => 'プロフィール', 'settings' => 'サイト設定', 'stats' => '数値実績',
    'skills' => 'スキル', 'projects' => '実績', 'experience' => '経歴', 'posts' => 'ブログ', 'socials' => 'SNSリンク',
    'messages' => 'メッセージ', 'downloads' => '履歴書DL履歴', 'users' => '会員ユーザー', 'subscribers' => '購読者', 'comments' => 'コメント',
    'mail' => 'メール設定', 'backup' => 'バックアップ', 'account' => '管理者アカウント',
];
?><!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<meta name="csrf" content="<?= csrf_token() ?>">
<meta name="base" content="<?= e(BASE) ?>">
<title>管理画面</title>
<?php component('layout/theme-script'); ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&family=Noto+Sans+JP:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>">
</head>
<body class="min-h-screen">
<div class="flex min-h-screen">
  <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 overflow-y-auto border-r border-slate-200 bg-white p-4 transition max-lg:-translate-x-full dark:border-white/10 dark:bg-ink-900">
    <a href="<?= url('index.php') ?>" class="flex items-center gap-2 px-2 py-3 font-mono text-sm font-bold text-slate-900 dark:text-white">
      <span class="grid size-8 place-items-center rounded-lg bg-slate-900 text-brand-400 dark:bg-white/10">&lt;/&gt;</span> Admin
    </a>
    <nav class="mt-4 grid gap-0.5 text-sm" id="tabs">
      <?php foreach ($tabs as $k => $v): ?>
        <?php if (in_array($k, ['profile', 'messages', 'mail'], true)): ?><p class="mt-4 px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-400"><?= ['profile' => 'コンテンツ', 'messages' => 'コミュニティ', 'mail' => 'システム'][$k] ?></p><?php endif; ?>
        <a href="#<?= $k ?>" data-tab="<?= $k ?>" class="flex items-center justify-between rounded-lg px-3 py-2 font-medium text-slate-600 hover:bg-slate-100 aria-[current]:bg-slate-100 aria-[current]:text-slate-900 dark:text-slate-400 dark:hover:bg-white/5 dark:aria-[current]:bg-white/10 dark:aria-[current]:text-white">
          <?= $v ?><span class="hidden rounded-full bg-rose-500 px-1.5 text-[10px] font-bold text-white" data-badge="<?= $k ?>"></span>
        </a>
      <?php endforeach; ?>
    </nav>
  </aside>

  <div class="flex-1 lg:pl-64">
    <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-3 border-b border-slate-200 bg-white/80 px-5 backdrop-blur dark:border-white/10 dark:bg-ink-950/80">
      <div class="flex items-center gap-3">
        <button class="icon-btn lg:hidden" id="side-toggle" aria-label="メニュー"><?= icon('menu') ?></button>
        <h1 id="page-title" class="text-lg font-bold text-slate-900 dark:text-white">ダッシュボード</h1>
      </div>
      <div class="flex items-center gap-2">
        <span class="hidden text-xs text-slate-500 sm:inline"><?= e($me['name']) ?></span>
        <button class="icon-btn" data-theme-toggle aria-label="テーマ切替"><span class="hidden dark:block"><?= icon('sun') ?></span><span class="dark:hidden"><?= icon('moon') ?></span></button>
        <a class="btn-ghost px-3!" href="<?= url('index.php') ?>" target="_blank"><?= icon('external', 'size-4') ?><span class="hidden sm:inline">サイトを見る</span></a>
        <a class="icon-btn" href="<?= url('admin/logout.php?t=' . csrf_token()) ?>" aria-label="ログアウト"><?= icon('logout') ?></a>
      </div>
    </header>
    <main id="view" class="mx-auto max-w-5xl p-5 sm:p-8"><p class="text-slate-500">読み込み中…</p></main>
  </div>
</div>
<div id="toast" class="pointer-events-none fixed bottom-6 left-1/2 z-50 -translate-x-1/2 rounded-xl px-5 py-3 text-sm font-medium text-white opacity-0 shadow-lg transition"></div>
<script>window.TABS = <?= json_encode($tabs, JSON_UNESCAPED_UNICODE) ?>;</script>
<script type="module" src="<?= asset('assets/js/admin/main.js') ?>"></script>
</body>
</html>
