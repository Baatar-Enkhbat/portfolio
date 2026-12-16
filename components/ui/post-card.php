<?php /** ブログ記事カード @var array $post  @var string $tag h2|h3 */
$tag = $tag ?? 'h3'; ?>
<a href="<?= url('post.php?slug=' . urlencode($post['slug'])) ?>" class="reveal card group block overflow-hidden transition hover:-translate-y-1 hover:border-brand-400/60">
  <?php if (!empty($post['cover'])): ?><img src="<?= e(img($post['cover'])) ?>" alt="" loading="lazy" class="aspect-video w-full object-cover"><?php endif; ?>
  <div class="p-6">
    <div class="flex items-center justify-between">
      <time class="font-mono text-xs text-slate-500" datetime="<?= e($post['date'] ?? '') ?>"><?= format_date($post['date'] ?? '') ?></time>
      <?php if (!empty($post['members_only'])): ?><span class="inline-flex items-center gap-1 rounded-md bg-violet-500/10 px-2 py-0.5 text-[11px] font-semibold text-violet-600 dark:text-violet-300"><?= icon('lock', 'size-3') ?>会員限定</span><?php endif; ?>
    </div>
    <<?= $tag ?> class="mt-2 font-bold text-slate-900 group-hover:text-brand-600 dark:text-white dark:group-hover:text-brand-300"><?= e($post['title']) ?></<?= $tag ?>>
    <p class="mt-2 line-clamp-3 text-sm text-slate-600 dark:text-slate-400"><?= e($post['excerpt'] ?? '') ?></p>
    <?php component('ui/tag-list', ['tags' => $post['tags'] ?? [], 'prefix' => '#', 'class' => 'mt-4']); ?>
  </div>
</a>
