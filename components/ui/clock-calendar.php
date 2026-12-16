<?php
/**
 * ライブ時計 + 月カレンダー (JS: modules/clock.js, modules/calendar.js)
 * @var string   $timezone   例: Asia/Tokyo
 * @var string   $label      例: Tokyo, JP
 * @var string[] $postDates  ブログ投稿日 (Y-m-d) → カレンダーに点で表示
 */
?>
<aside class="reveal card p-6" aria-label="時計とカレンダー">
  <div class="flex items-center justify-between">
    <p class="font-mono text-xs tracking-widest text-slate-500 uppercase"><?= e($label) ?></p>
    <span class="chip" data-clock-tz>JST</span>
  </div>
  <p class="mt-2 font-mono text-5xl font-bold text-slate-900 tabular-nums dark:text-white" data-clock="<?= e($timezone) ?>">--:--</p>
  <p class="mt-1 text-sm text-slate-500" data-clock-date>&nbsp;</p>

  <div class="mt-6 border-t border-slate-200 pt-5 dark:border-white/10" data-calendar='<?= e(json_encode($postDates)) ?>'>
    <div class="mb-3 flex items-center justify-between">
      <button type="button" class="icon-btn size-8!" data-cal-prev aria-label="前の月"><?= icon('chev-l', 'size-4') ?></button>
      <p class="text-sm font-semibold text-slate-900 dark:text-white" data-cal-title aria-live="polite"></p>
      <button type="button" class="icon-btn size-8!" data-cal-next aria-label="次の月"><?= icon('chev-r', 'size-4') ?></button>
    </div>
    <div class="grid grid-cols-7 text-center text-[11px] font-semibold text-slate-400">
      <span class="text-rose-500">日</span><span>月</span><span>火</span><span>水</span><span>木</span><span>金</span><span class="text-sky-500">土</span>
    </div>
    <div class="mt-1 grid grid-cols-7 gap-1 text-center text-sm" data-cal-grid></div>
    <p class="mt-3 flex items-center gap-2 text-[11px] text-slate-500"><span class="size-1.5 rounded-full bg-violet-500"></span>ブログ投稿日</p>
  </div>
</aside>
