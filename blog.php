<?php
require __DIR__ . '/includes/bootstrap.php';
$posts = published_posts();
$tag = trim((string)($_GET['tag'] ?? ''));
$q = trim((string)($_GET['q'] ?? ''));
$allTags = array_values(array_unique(array_merge(...array_map(fn($p) => $p['tags'] ?? [], $posts ?: [['tags' => []]]))));
if ($tag !== '') $posts = array_filter($posts, fn($p) => in_array($tag, $p['tags'] ?? [], true));
if ($q !== '') $posts = array_filter($posts, fn($p) => mb_stripos($p['title'] . ' ' . ($p['excerpt'] ?? '') . ' ' . ($p['content'] ?? ''), $q) !== false);

$per = 9;
$total = count($posts);
$pages = max(1, (int)ceil($total / $per));
$page = max(1, min($pages, (int)($_GET['page'] ?? 1)));
$posts = array_slice(array_values($posts), ($page - 1) * $per, $per);

component('layout/page-start', ['title' => 'ブログ', 'active' => 'blog']);
$qs = fn($extra) => '?' . http_build_query(array_filter(array_merge(['tag' => $tag, 'q' => $q], $extra)));
?>
<section class="section pt-32">
  <div class="container-x">
    <?php component('ui/section-heading', ['en' => 'Blog', 'title' => 'ブログ', 'tag' => 'h1']); ?>
    <form class="mt-8 flex max-w-xl gap-2" method="get">
      <?php if ($tag): ?><input type="hidden" name="tag" value="<?= e($tag) ?>"><?php endif; ?>
      <input class="input" type="search" name="q" value="<?= e($q) ?>" placeholder="記事を検索…" aria-label="検索">
      <button class="btn-primary">検索</button>
    </form>
    <div class="mt-5 flex flex-wrap gap-2">
      <a class="filter-btn" aria-pressed="<?= $tag === '' ? 'true' : 'false' ?>" href="<?= url('blog.php') . ($q ? '?q=' . urlencode($q) : '') ?>">すべて</a>
      <?php foreach ($allTags as $t): ?>
        <a class="filter-btn" aria-pressed="<?= $tag === $t ? 'true' : 'false' ?>" href="<?= $qs(['tag' => $t, 'page' => null]) ?>">#<?= e($t) ?></a>
      <?php endforeach; ?>
    </div>

    <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($posts as $po) component('ui/post-card', ['post' => $po, 'tag' => 'h2']); ?>
    </div>
    <?php if (!$posts): ?><p class="mt-10 text-slate-500">記事が見つかりませんでした。</p><?php endif; ?>

    <?php if ($pages > 1): ?>
      <nav class="mt-12 flex justify-center gap-2" aria-label="ページ">
        <?php for ($i = 1; $i <= $pages; $i++): ?>
          <a class="filter-btn" aria-pressed="<?= $i === $page ? 'true' : 'false' ?>" href="<?= $qs(['page' => $i]) ?>"><?= $i ?></a>
        <?php endfor; ?>
      </nav>
    <?php endif; ?>
  </div>
</section>
<?php component('layout/page-end'); ?>
