<?php /** 経歴タイムライン (開始日の新しい順) @var int $num */
$exp = site()['experience'] ?? [];
usort($exp, fn($a, $b) => strcmp($b['start'] ?? '', $a['start'] ?? '')); ?>
<section id="experience" class="section bg-white/60 dark:bg-ink-900/50">
  <div class="container-x">
    <div class="reveal"><?php component('ui/section-heading', ['num' => $num, 'en' => 'Experience', 'title' => '今までやったこと']); ?></div>
    <ol class="relative mt-12 space-y-8 border-l border-slate-200 pl-8 dark:border-white/10">
      <?php foreach ($exp as $x) component('ui/timeline-item', ['item' => $x]); ?>
    </ol>
  </div>
</section>
