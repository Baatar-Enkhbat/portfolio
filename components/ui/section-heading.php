<?php
/**
 * セクション見出し
 * @var int    $num    番号 (01, 02 …)
 * @var string $en     英語ラベル
 * @var string $title  日本語見出し
 * @var string $tag    h1|h2
 */
$tag = $tag ?? 'h2';
?>
<div>
  <p class="eyebrow"><?= isset($num) ? sprintf('%02d · ', $num) : '' ?><?= e($en) ?></p>
  <<?= $tag ?> class="h2"><?= e($title) ?></<?= $tag ?>>
</div>
