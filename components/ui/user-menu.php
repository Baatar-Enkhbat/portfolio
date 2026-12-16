<?php /** ログイン中ユーザーのメニュー (Popover API) @var array $me */ ?>
<button type="button" class="icon-btn" popovertarget="user-menu" aria-label="アカウント"><?= icon('user') ?></button>
<div id="user-menu" popover class="card top-16 right-[max(1rem,calc((100vw-72rem)/2+2rem))] bottom-auto left-auto m-0 w-60 p-2 text-sm">
  <p class="truncate px-3 py-2 text-xs text-slate-500"><?= e($me['name']) ?> · 会員</p>
  <?php if (!empty(site()['profile']['resume'])): ?>
    <a class="menu-item" href="<?= url('download.php?f=resume') ?>"><?= icon('download', 'size-4') ?>履歴書をダウンロード</a>
  <?php endif; ?>
  <a class="menu-item" href="<?= url('account.php') ?>"><?= icon('user', 'size-4') ?>アカウント設定</a>
  <a class="menu-item text-rose-600" href="<?= url('logout.php?t=' . csrf_token()) ?>"><?= icon('logout', 'size-4') ?>ログアウト</a>
</div>
