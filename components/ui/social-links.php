<?php
/**
 * SNSリンク一覧 (アイコンは currentColor → ダーク/ライト自動対応)
 * @var string $variant icon|button
 * @var string $class
 */
$socials = site()['socials'] ?? [];
if (!$socials) return;
$asButton = ($variant ?? 'icon') === 'button';
?>
<div class="flex flex-wrap gap-2 <?= e($class ?? '') ?>">
  <?php foreach ($socials as $s): ?>
    <a class="<?= $asButton ? 'btn-ghost px-3!' : 'icon-btn' ?>" href="<?= e($s['url']) ?>" target="_blank" rel="noopener me" aria-label="<?= e($s['name']) ?>" title="<?= e($s['name']) ?>">
      <?= icon($s['icon'] ?? 'link', $asButton ? 'size-4' : 'size-5') ?><?= $asButton ? e($s['name']) : '' ?>
    </a>
  <?php endforeach; ?>
</div>
