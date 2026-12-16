<?php
/**
 * カテゴリーフィルター (JS: modules/filters.js)
 * @var string   $group  対象グループ名 (data-filter-items と一致させる)
 * @var string[] $items  カテゴリー一覧
 */
?>
<div class="flex flex-wrap gap-2" data-filter-group="<?= e($group) ?>" role="toolbar" aria-label="絞り込み">
  <button type="button" class="filter-btn" data-filter="*" aria-pressed="true">すべて</button>
  <?php foreach ($items as $c): ?>
    <button type="button" class="filter-btn" data-filter="<?= e($c) ?>" aria-pressed="false"><?= e($c) ?></button>
  <?php endforeach; ?>
</div>
