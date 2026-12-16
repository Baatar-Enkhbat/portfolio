<?php
/**
 * 上部ナビゲーション
 * @var string $active  home|blog|auth
 */
$P = site()['profile'] ?? [];
$me = current_user();
$labels = ['about' => '自己紹介', 'skills' => 'スキル', 'projects' => '実績', 'experience' => '経歴', 'blog' => 'ブログ', 'contact' => 'お問い合わせ'];
$href = fn(string $id) => $id === 'blog' && $active !== 'home' ? url('blog.php') : url('index.php') . '#' . $id;
$links = array_filter(nav_sections(), fn($k) => isset($labels[$k]));
?>
<header id="topbar" class="fixed inset-x-0 top-0 z-50 border-b border-transparent transition-colors duration-300">
  <div class="container-x flex h-16 items-center justify-between gap-4">
    <a href="<?= url('index.php') ?>" class="flex items-center gap-2 font-mono text-sm font-bold text-slate-900 dark:text-white">
      <span class="grid size-8 place-items-center rounded-lg bg-slate-900 text-brand-400 dark:bg-white/10">&lt;/&gt;</span>
      <span class="hidden sm:inline"><?= e($P['name_en'] ?? $P['name'] ?? 'Portfolio') ?></span>
    </a>

    <nav class="hidden items-center lg:flex" aria-label="メイン">
      <?php foreach ($links as $id): ?>
        <a class="nav-link" data-nav="<?= $id ?>" href="<?= $href($id) ?>"><?= $labels[$id] ?></a>
      <?php endforeach; ?>
    </nav>

    <div class="flex items-center gap-2">
      <?php component('ui/theme-toggle'); ?>
      <?php component('ui/resume-button', ['class' => 'hidden px-4! sm:inline-flex', 'label' => '履歴書']); ?>
      <?php if (is_admin()): ?>
        <a href="<?= url('admin/') ?>" class="icon-btn" title="管理画面 (管理者としてログイン中)" aria-label="管理画面"><?= icon('shield') ?></a>
      <?php endif; ?>
      <?php if ($me): component('ui/user-menu', ['me' => $me]); else: ?>
        <a href="<?= url('login.php') ?>" class="nav-link hidden sm:inline-flex">ログイン</a>
        <a href="<?= url('register.php') ?>" class="btn-ghost hidden px-4! md:inline-flex">登録</a>
      <?php endif; ?>
      <button type="button" class="icon-btn lg:hidden" popovertarget="mobile-menu" aria-label="メニュー"><?= icon('menu') ?></button>
    </div>
  </div>

  <!-- モバイルメニュー (ネイティブ Popover API: JS不要) -->
  <div id="mobile-menu" popover class="inset-x-0 top-16 bottom-auto m-0 h-fit w-full border-y border-slate-200 bg-white/95 p-0 backdrop-blur dark:border-white/10 dark:bg-ink-900/95 lg:hidden">
    <nav class="container-x grid gap-1 py-4">
      <?php foreach ($links as $id): ?>
        <a class="nav-link" href="<?= $href($id) ?>" data-close-popover><?= $labels[$id] ?></a>
      <?php endforeach; ?>
      <div class="mt-2 flex gap-2">
        <?php component('ui/resume-button', ['class' => 'flex-1', 'label' => '履歴書']); ?>
        <?php if (!$me): ?>
          <a href="<?= url('login.php') ?>" class="btn-ghost flex-1">ログイン</a>
          <a href="<?= url('register.php') ?>" class="btn-ghost flex-1">登録</a>
        <?php endif; ?>
      </div>
    </nav>
  </div>
</header>
