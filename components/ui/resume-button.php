<?php
/**
 * 履歴書ダウンロードボタン
 *  - 会員限定 & 未ログイン → 🔒 ログインページへ (ログイン後に戻ってくる)
 *  - それ以外             → download.php 経由でダウンロード
 * @var string $label
 * @var string $variant primary|ghost
 * @var string $class
 */
$P = site()['profile'] ?? [];
if (empty($P['resume'])) return;
$locked = ($P['resume_members_only'] ?? true) && !is_member();
$href = $locked ? url('login.php?' . http_build_query(['next' => 'index.php', 'reason' => 'resume'])) : url('download.php?f=resume');
$cls = ($variant ?? 'primary') === 'ghost' ? 'btn-ghost' : 'btn-primary';
?>
<a href="<?= e($href) ?>" class="<?= $cls ?> <?= e($class ?? '') ?>" <?= $locked ? 'title="会員限定: ログインするとダウンロードできます"' : '' ?>>
  <?= icon($locked ? 'lock' : 'download', 'size-4') ?><?= e($label ?? '履歴書をダウンロード') ?>
</a>
