<?php /** 「転職活動中」バッジ @var array $profile */
if (empty($profile['available'])) return; ?>
<p class="reveal inline-flex items-center gap-2 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-700 dark:text-emerald-300">
  <span class="relative flex size-2"><span class="absolute inline-flex size-full animate-ping rounded-full bg-emerald-400 opacity-75"></span><span class="relative inline-flex size-2 rounded-full bg-emerald-500"></span></span>
  <?= e($profile['available_text'] ?? '転職活動中') ?>
</p>
