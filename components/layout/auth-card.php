<?php
/**
 * 認証ページ (ログイン / 登録 / アカウント) 共通カード
 * @var string   $title    ページタイトル
 * @var string   $eyebrow  小見出し
 * @var string   $heading  見出し
 * @var string   $sub      説明 (HTML可)
 * @var string[] $errors   エラー一覧
 * @var string   $notice   上部のお知らせ (HTML可)
 * @var callable $body     フォーム描画
 */
component('layout/page-start', ['title' => $title, 'active' => 'auth', 'bare' => $bare ?? false]); ?>
<section class="relative isolate flex min-h-svh items-center justify-center overflow-hidden px-5 pt-24 pb-16">
  <div class="grid-bg absolute inset-0 -z-10"></div>
  <div class="pointer-events-none absolute top-1/4 left-1/4 -z-10 size-72 animate-blob rounded-full bg-brand-400/20 blur-3xl"></div>
  <div class="card w-full max-w-md p-8">
    <p class="eyebrow"><?= e($eyebrow ?? 'Account') ?></p>
    <h1 class="mt-2 text-2xl font-bold text-slate-900 dark:text-white"><?= e($heading) ?></h1>
    <?php if (!empty($sub)): ?><p class="mt-1 text-sm text-slate-500"><?= $sub ?></p><?php endif; ?>
    <?php if (!empty($notice)): ?>
      <p class="mt-5 rounded-xl border border-brand-400/30 bg-brand-400/10 p-4 text-sm leading-relaxed text-slate-700 dark:text-slate-200"><?= $notice ?></p>
    <?php endif; ?>
    <?php if (!empty($errors)): ?>
      <ul class="mt-5 space-y-1 rounded-xl border border-rose-500/30 bg-rose-500/10 p-4 text-sm text-rose-700 dark:text-rose-300">
        <?php foreach ($errors as $er): ?><li>• <?= e($er) ?></li><?php endforeach; ?>
      </ul>
    <?php endif; ?>
    <?php $body(); ?>
  </div>
</section>
<?php component('layout/page-end');
