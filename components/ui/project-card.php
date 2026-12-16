<?php /** 実績カード @var array $project */
$p = $project; ?>
<article class="reveal card group flex flex-col overflow-hidden transition hover:-translate-y-1 hover:border-brand-400/60 hover:shadow-xl"
         data-cat="<?= e($p['category'] ?? '') ?>" data-date="<?= e($p['date'] ?? '') ?>" data-title="<?= e($p['title'] ?? '') ?>" data-featured="<?= !empty($p['featured']) ? 1 : 0 ?>">
  <div class="relative aspect-video overflow-hidden bg-linear-to-br from-brand-500/20 via-violet-500/20 to-emerald-400/20">
    <?php if (!empty($p['image'])): ?>
      <img src="<?= e(img($p['image'])) ?>" alt="" loading="lazy" class="size-full object-cover transition duration-500 group-hover:scale-105">
    <?php else: ?>
      <div class="grid size-full place-items-center text-slate-400/60"><?= icon('code', 'size-12') ?></div>
    <?php endif; ?>
    <?php if (!empty($p['featured'])): ?><span class="absolute top-3 left-3 rounded-md bg-amber-400 px-2 py-0.5 text-[11px] font-bold text-ink-950">★ Featured</span><?php endif; ?>
  </div>
  <div class="flex flex-1 flex-col p-6">
    <div class="flex items-center justify-between text-xs text-slate-500">
      <span class="font-semibold text-brand-600 dark:text-brand-400"><?= e($p['category'] ?? '') ?></span>
      <time class="font-mono" datetime="<?= e($p['date'] ?? '') ?>"><?= e(substr($p['date'] ?? '', 0, 7)) ?></time>
    </div>
    <h3 class="mt-2 text-lg font-bold text-slate-900 dark:text-white"><?= e($p['title'] ?? '') ?></h3>
    <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-600 dark:text-slate-400"><?= nl2br(e($p['description'] ?? '')) ?></p>
    <?php component('ui/tag-list', ['tags' => $p['tags'] ?? [], 'class' => 'mt-4']); ?>
    <div class="mt-5 flex gap-4 text-sm font-semibold">
      <?php if (!empty($p['url'])): ?><a class="inline-flex items-center gap-1 text-slate-900 hover:text-brand-600 dark:text-white dark:hover:text-brand-300" href="<?= e($p['url']) ?>" target="_blank" rel="noopener">デモ <?= icon('external', 'size-4') ?></a><?php endif; ?>
      <?php if (!empty($p['github'])): ?><a class="inline-flex items-center gap-1 text-slate-500 hover:text-slate-900 dark:hover:text-white" href="<?= e($p['github']) ?>" target="_blank" rel="noopener"><?= icon('github', 'size-4') ?> コード</a><?php endif; ?>
    </div>
  </div>
</article>
