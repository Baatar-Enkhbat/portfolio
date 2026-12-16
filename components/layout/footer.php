<?php /** フッター (SNS + ニュースレター購読) */
$P = site()['profile'] ?? []; ?>
<footer class="border-t border-slate-200 dark:border-white/10">
  <div class="container-x grid gap-10 py-14 md:grid-cols-2">
    <div>
      <p class="font-mono text-sm font-bold text-slate-900 dark:text-white">&lt;<?= e($P['name_en'] ?? $P['name'] ?? '') ?> /&gt;</p>
      <p class="mt-3 max-w-sm text-sm text-slate-500"><?= e($P['title'] ?? '') ?></p>
      <?php component('ui/social-links', ['class' => 'mt-5']); ?>
    </div>
    <?php component('ui/subscribe-form'); ?>
  </div>
  <div class="border-t border-slate-200 py-6 text-center font-mono text-xs text-slate-500 dark:border-white/10">
    © <?= date('Y') ?> <?= e($P['name'] ?? '') ?> — Built with PHP · Tailwind CSS v4 · JavaScript
  </div>
</footer>
