<?php /** 経歴タイムラインの1項目 @var array $item */
$x = $item; ?>
<li class="reveal relative">
  <span class="absolute -left-[49px] grid size-9 place-items-center rounded-full border border-slate-200 bg-white text-brand-600 dark:border-white/10 dark:bg-ink-800 dark:text-brand-400">
    <?= icon(($x['type'] ?? 'work') === 'education' ? 'cap' : 'briefcase', 'size-4') ?>
  </span>
  <div class="card p-6">
    <div class="flex flex-wrap items-baseline justify-between gap-2">
      <h3 class="text-lg font-bold text-slate-900 dark:text-white"><?= e($x['title'] ?? '') ?></h3>
      <span class="font-mono text-xs text-slate-500"><?= e($x['start'] ?? '') ?> — <?= e(($x['end'] ?? '') ?: '現在') ?></span>
    </div>
    <p class="mt-1 text-sm font-medium text-brand-600 dark:text-brand-400"><?= e($x['org'] ?? '') ?></p>
    <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-400"><?= nl2br(e($x['description'] ?? '')) ?></p>
    <?php component('ui/tag-list', ['tags' => $x['skills'] ?? [], 'class' => 'mt-4']); ?>
  </div>
</li>
