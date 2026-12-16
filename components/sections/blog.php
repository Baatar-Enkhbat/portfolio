<?php /** 最新ブログ記事 3件 @var int $num */
$posts = array_slice(published_posts(), 0, 3); ?>
<section id="blog" class="section">
  <div class="container-x">
    <div class="reveal flex flex-wrap items-end justify-between gap-4">
      <?php component('ui/section-heading', ['num' => $num, 'en' => 'Blog', 'title' => 'ブログ']); ?>
      <a href="<?= url('blog.php') ?>" class="btn-ghost">すべての記事 <?= icon('arrow', 'size-4') ?></a>
    </div>
    <div class="mt-12 grid gap-6 md:grid-cols-3">
      <?php foreach ($posts as $po) component('ui/post-card', ['post' => $po]); ?>
      <?php if (!$posts): ?><p class="text-sm text-slate-500">まだ記事はありません。</p><?php endif; ?>
    </div>
  </div>
</section>
