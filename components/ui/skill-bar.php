<?php /** スキル進捗バー @var array $skill */
$lv = max(0, min(100, (int)($skill['level'] ?? 0))); ?>
<div class="reveal" data-cat="<?= e($skill['category'] ?? 'その他') ?>">
  <div class="mb-2 flex items-baseline justify-between">
    <p class="font-semibold text-slate-900 dark:text-white"><?= e($skill['name']) ?> <span class="ml-2 text-xs font-normal text-slate-500"><?= e($skill['category'] ?? '') ?></span></p>
    <p class="font-mono text-sm text-slate-500"><span data-count="<?= $lv ?>">0</span>%</p>
  </div>
  <div class="h-2 overflow-hidden rounded-full bg-slate-200 dark:bg-white/10" role="progressbar" aria-valuenow="<?= $lv ?>" aria-valuemin="0" aria-valuemax="100" aria-label="<?= e($skill['name']) ?>">
    <div class="bar-fill h-full rounded-full bg-linear-to-r from-brand-500 to-violet-500" data-width="<?= $lv ?>"></div>
  </div>
</div>
