<?php /** 実績 (絞り込み + 並び替え) @var int $num */
$projects = site()['projects'] ?? [];
$cats = array_values(array_unique(array_filter(array_map(fn($p) => $p['category'] ?? '', $projects)))); ?>
<section id="projects" class="section">
  <div class="container-x">
    <div class="reveal flex flex-wrap items-end justify-between gap-6">
      <?php component('ui/section-heading', ['num' => $num, 'en' => 'Works', 'title' => '実績']); ?>
      <div class="flex flex-wrap items-center gap-2">
        <?php component('ui/filter-bar', ['group' => 'projects', 'items' => $cats]); ?>
        <select class="input w-auto! py-1.5!" data-sort="projects" aria-label="並び替え">
          <option value="new">新しい順</option>
          <option value="old">古い順</option>
          <option value="title">タイトル順</option>
          <option value="featured">おすすめ順</option>
        </select>
      </div>
    </div>
    <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3" data-filter-items="projects">
      <?php foreach ($projects as $pr) component('ui/project-card', ['project' => $pr]); ?>
    </div>
    <p class="mt-10 hidden text-center text-sm text-slate-500" data-empty="projects">該当する実績はありません。</p>
  </div>
</section>
