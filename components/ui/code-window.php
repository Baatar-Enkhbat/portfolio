<?php
/**
 * Hero 右側のコードエディタ風カード
 * @var array $profile
 * @var array $skills
 */
$str = fn($v) => '<span class="text-emerald-300">\'' . e($v) . '\'</span>';
// スキルを2つずつ改行 (スマホでも横にはみ出さない)
$items = array_map(fn($s) => '<span class="text-amber-300">\'' . e($s['name']) . '\'</span>', array_slice($skills, 0, 4));
$stack = implode('', array_map(fn($pair) => "\n    " . implode(', ', $pair) . ',', array_chunk($items, 2))) . "\n  ";
?>
<div class="reveal animate-floaty min-w-0">
  <div class="card overflow-hidden bg-ink-900! font-mono text-xs leading-relaxed text-slate-300 sm:text-[13px] shadow-2xl shadow-brand-500/10 dark:bg-ink-900/80!">
    <div class="flex items-center gap-2 border-b border-white/10 px-4 py-3">
      <span class="size-3 rounded-full bg-rose-400"></span><span class="size-3 rounded-full bg-amber-400"></span><span class="size-3 rounded-full bg-emerald-400"></span>
      <span class="ml-3 text-xs text-slate-500">engineer.ts</span>
    </div>
<pre class="overflow-x-auto px-3.5 py-4 sm:p-5"><code><span class="text-violet-400">const</span> <span class="text-sky-300">engineer</span> = {
  name: <?= $str($profile['name_en'] ?? '') ?>,
  role: <?= $str(($profile['roles'] ?? [''])[0] ?? '') ?>,
  location: <?= $str($profile['location'] ?? '') ?>,
  stack: [<?= $stack ?>],
  openToWork: <span class="text-violet-400"><?= !empty($profile['available']) ? 'true' : 'false' ?></span>,
};

<span class="text-slate-500">// 今日もコードを書いています ☕</span>
<span class="text-violet-400">await</span> engineer.<span class="text-sky-300">build</span>(<span class="text-emerald-300">'something great'</span>);</code></pre>
  </div>
</div>
