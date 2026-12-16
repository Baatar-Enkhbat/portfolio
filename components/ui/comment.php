<?php /** ブログのコメント1件 @var array $comment */ ?>
<div class="card p-5">
  <div class="flex items-center justify-between text-xs text-slate-500">
    <span class="font-semibold text-slate-700 dark:text-slate-200"><?= e($comment['name']) ?><?php if (!empty($comment['admin'])): ?> <span class="chip ml-1 text-brand-600!">著者</span><?php endif; ?></span>
    <time datetime="<?= e($comment['date']) ?>"><?= e(date('Y.m.d H:i', strtotime($comment['date']))) ?></time>
  </div>
  <p class="mt-2 text-sm whitespace-pre-line"><?= e($comment['body']) ?></p>
</div>
