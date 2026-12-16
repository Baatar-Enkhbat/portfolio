<?php
/**
 * 会員限定コンテンツのロック表示
 * @var string $reason  login.php の reason (resume|members)
 * @var string $next    ログイン後に戻るページ
 * @var string $text    説明文
 */
$q = http_build_query(['next' => $next ?? 'index.php', 'reason' => $reason ?? 'members']); ?>
<div class="card relative mt-10 overflow-hidden p-8 text-center">
  <div class="pointer-events-none absolute inset-x-0 -top-24 h-24 bg-linear-to-b from-transparent to-slate-50 dark:to-ink-950"></div>
  <span class="mx-auto grid size-12 place-items-center rounded-2xl bg-violet-500/10 text-violet-600 dark:text-violet-300"><?= icon('lock', 'size-6') ?></span>
  <p class="mt-4 font-bold text-slate-900 dark:text-white">会員限定コンテンツです</p>
  <p class="mt-1 text-sm text-slate-500"><?= e($text ?? '続きを読むにはログインまたは無料登録してください。') ?></p>
  <div class="mt-6 flex justify-center gap-3">
    <a class="btn-primary" href="<?= url('login.php?' . $q) ?>">ログイン</a>
    <a class="btn-ghost" href="<?= url('register.php?' . $q) ?>">無料登録</a>
  </div>
</div>
