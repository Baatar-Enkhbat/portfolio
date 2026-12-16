<?php /** ニュースレター購読フォーム (api/subscribe.php) */ ?>
<div>
  <p class="font-semibold text-slate-900 dark:text-white">ニュースレター購読</p>
  <p class="mt-1 text-sm text-slate-500">新しいブログ記事や実績を公開したときにお知らせします。</p>
  <form class="mt-4" data-ajax-form action="<?= url('api/subscribe.php') ?>" method="post">
    <?= csrf_field() ?>
    <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
    <div class="flex gap-2">
      <input class="input" type="email" name="email" required placeholder="you@example.com" aria-label="メールアドレス" autocomplete="email">
      <button class="btn-primary shrink-0">購読</button>
    </div>
    <p class="mt-2 text-xs" data-form-msg role="status"></p>
  </form>
</div>
