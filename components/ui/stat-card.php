<?php /** 数値カード (カウントアップ) @var array $stat */ ?>
<div class="card p-5">
  <p class="text-3xl font-extrabold text-slate-900 dark:text-white" data-count="<?= (int)$stat['value'] ?>">0</p>
  <p class="mt-1 text-xs text-slate-500"><?= e($stat['label']) ?><?= e($stat['suffix'] ?? '') ?></p>
</div>
