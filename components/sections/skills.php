<?php /** スキル一覧 (カテゴリーで絞り込み) @var int $num */
$skills = site()['skills'] ?? [];
$cats = array_values(array_unique(array_map(fn($s) => $s['category'] ?? 'その他', $skills))); ?>
<section id="skills" class="section bg-white/60 dark:bg-ink-900/50">
  <div class="container-x">
    <div class="reveal flex flex-wrap items-end justify-between gap-6">
      <?php component('ui/section-heading', ['num' => $num, 'en' => 'Skills', 'title' => 'スキル一覧']); ?>
      <?php component('ui/filter-bar', ['group' => 'skills', 'items' => $cats]); ?>
    </div>
    <div class="mt-12 grid gap-x-10 gap-y-7 md:grid-cols-2" data-filter-items="skills">
      <?php foreach ($skills as $sk) component('ui/skill-bar', ['skill' => $sk]); ?>
    </div>
  </div>
</section>
