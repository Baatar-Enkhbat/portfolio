<?php
/** ブログ記事 (会員限定記事は未ログインだと概要のみ表示) */
require __DIR__ . '/includes/bootstrap.php';

$slug = (string)($_GET['slug'] ?? '');
$post = null;
foreach (site()['posts'] ?? [] as $p) {
    if (($p['slug'] ?? '') === $slug && (!empty($p['published']) || is_admin())) { $post = $p; break; }
}

if (!$post) {
    http_response_code(404);
    component('layout/page-start', ['title' => '404', 'active' => 'blog']); ?>
    <section class="section pt-40 text-center"><p class="font-mono text-6xl font-bold text-slate-300">404</p><p class="mt-4">記事が見つかりません。</p><a class="btn-ghost mt-8" href="<?= url('blog.php') ?>">ブログへ戻る</a></section>
    <?php component('layout/page-end');
    exit;
}

$self = 'post.php?slug=' . rawurlencode($slug);
$viewer = viewer();
$locked = !empty($post['members_only']) && !is_member();

// コメント投稿 (会員・管理者のみ)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$viewer) redirect('login.php?' . http_build_query(['next' => $self, 'reason' => 'members']));
    if (!csrf_check()) { flash('セッションが切れました。再度お試しください', 'err'); redirect($self); }
    $body = trim((string)($_POST['body'] ?? ''));
    if ($body === '' || mb_strlen($body) > 2000) flash('コメントは1〜2000文字で入力してください', 'err');
    elseif (rate_limited('comment', 20)) flash('連続投稿はできません。少し待ってください', 'err');
    else {
        try {
            json_append('comments', ['id' => uid(), 'post' => $post['id'], 'user' => $viewer['id'], 'name' => $viewer['name'],
                                     'admin' => $viewer['admin'], 'body' => $body, 'date' => date('c')]);
            flash('コメントを投稿しました');
        } catch (RuntimeException $ex) { flash($ex->getMessage(), 'err'); }
    }
    redirect($self . '#comments');
}
$comments = array_values(array_filter(json_read('comments', []), fn($c) => $c['post'] === $post['id']));

component('layout/page-start', ['title' => $post['title'], 'active' => 'blog']);
?>
<article class="section pt-32">
  <div class="container-x max-w-3xl">
    <a href="<?= url('blog.php') ?>" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-brand-600"><?= icon('chev-l', 'size-4') ?>ブログ一覧</a>
    <div class="mt-4 flex flex-wrap gap-2">
      <?php if (empty($post['published'])): ?><span class="rounded bg-amber-400 px-2 py-0.5 text-xs font-bold text-ink-950">下書き (管理者のみ表示)</span><?php endif; ?>
      <?php if (!empty($post['members_only'])): ?><span class="inline-flex items-center gap-1 rounded bg-violet-500/10 px-2 py-0.5 text-xs font-semibold text-violet-600 dark:text-violet-300"><?= icon('lock', 'size-3') ?>会員限定</span><?php endif; ?>
    </div>
    <h1 class="mt-4 text-3xl leading-tight font-extrabold tracking-tight text-balance text-slate-900 sm:text-4xl dark:text-white"><?= e($post['title']) ?></h1>
    <div class="mt-4 flex flex-wrap items-center gap-3 text-sm text-slate-500">
      <time class="font-mono" datetime="<?= e($post['date'] ?? '') ?>"><?= format_date($post['date'] ?? '') ?></time>
      <?php component('ui/tag-list', ['tags' => $post['tags'] ?? [], 'prefix' => '#', 'link' => 'blog.php?tag=']); ?>
    </div>
    <?php if (!empty($post['cover'])): ?><img src="<?= e(img($post['cover'])) ?>" alt="" class="mt-8 w-full rounded-2xl object-cover"><?php endif; ?>

    <?php if ($locked): ?>
      <p class="mt-10 text-lg leading-relaxed text-slate-600 dark:text-slate-400"><?= e($post['excerpt'] ?? '') ?></p>
      <?php component('ui/members-gate', ['next' => $self, 'reason' => 'members']); ?>
    <?php else: ?>
      <div class="prose mt-10 max-w-none prose-slate dark:prose-invert prose-a:text-brand-600 prose-pre:bg-ink-900 dark:prose-a:text-brand-400">
        <?= render_content($post['content'] ?? '') ?>
      </div>

      <section id="comments" class="mt-16 border-t border-slate-200 pt-10 dark:border-white/10">
        <h2 class="text-xl font-bold text-slate-900 dark:text-white">コメント (<?= count($comments) ?>)</h2>
        <div class="mt-6 space-y-4">
          <?php foreach ($comments as $c) component('ui/comment', ['comment' => $c]); ?>
        </div>
        <?php if ($viewer): ?>
          <form method="post" class="mt-6 grid gap-3">
            <?= csrf_field() ?>
            <textarea name="body" class="input field-sizing-content min-h-24" maxlength="2000" required placeholder="<?= e($viewer['name']) ?> としてコメント…" aria-label="コメント"></textarea>
            <button class="btn-primary justify-self-start">投稿</button>
          </form>
        <?php else: ?>
          <p class="mt-6 text-sm text-slate-500">コメントするには <a class="font-semibold text-brand-600" href="<?= url('login.php?' . http_build_query(['next' => $self])) ?>">ログイン</a> または <a class="font-semibold text-brand-600" href="<?= url('register.php?' . http_build_query(['next' => $self])) ?>">無料登録</a> してください。</p>
        <?php endif; ?>
      </section>
    <?php endif; ?>
  </div>
</article>
<?php component('layout/page-end'); ?>
