<?php
/**
 * タグ (chip) 一覧
 * @var string[] $tags
 * @var string   $prefix  例: '#'
 * @var string   $link    指定するとリンクになる (例: 'blog.php?tag=')
 */
if (empty($tags)) return; ?>
<div class="flex flex-wrap gap-1.5 <?= e($class ?? '') ?>">
  <?php foreach ($tags as $t): ?>
    <?php if (!empty($link)): ?><a class="chip hover:border-brand-400" href="<?= url($link . urlencode($t)) ?>"><?= e(($prefix ?? '') . $t) ?></a>
    <?php else: ?><span class="chip"><?= e(($prefix ?? '') . $t) ?></span><?php endif; ?>
  <?php endforeach; ?>
</div>
