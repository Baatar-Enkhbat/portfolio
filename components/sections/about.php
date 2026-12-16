<?php /** 自己紹介 + 数値 + 時計/カレンダー  @var int $num */
$S = site(); $P = $S['profile'] ?? [];
$postDates = array_values(array_unique(array_map(fn($p) => substr($p['date'] ?? '', 0, 10), published_posts()))); ?>
<section id="about" class="section">
  <div class="container-x grid grid-cols-1 gap-10 lg:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)]">
    <div class="reveal">
      <?php component('ui/section-heading', ['num' => $num, 'en' => 'About', 'title' => '自己紹介']); ?>
      <div class="mt-6 flex items-start gap-5">
        <?php if (!empty($P['avatar'])): ?>
          <img src="<?= e(img($P['avatar'])) ?>" alt="<?= e($P['name'] ?? '') ?>" class="size-24 shrink-0 rounded-2xl object-cover ring-1 ring-slate-200 dark:ring-white/10" loading="lazy">
        <?php endif; ?>
        <div class="leading-relaxed text-pretty text-slate-600 dark:text-slate-400"><?= nl2br(e($P['bio'] ?? '')) ?></div>
      </div>
      <div class="mt-6 flex flex-wrap gap-x-6 gap-y-2 text-sm text-slate-500">
        <?php if (!empty($P['location'])): ?><span class="inline-flex items-center gap-1.5"><?= icon('pin', 'size-4') ?><?= e($P['location']) ?></span><?php endif; ?>
        <?php if (!empty($P['email'])): ?><a class="inline-flex items-center gap-1.5 hover:text-brand-600" href="mailto:<?= e($P['email']) ?>"><?= icon('mail', 'size-4') ?><?= e($P['email']) ?></a><?php endif; ?>
      </div>
      <div class="mt-10 grid grid-cols-2 gap-4 sm:grid-cols-4">
        <?php foreach ($S['stats'] ?? [] as $st) component('ui/stat-card', ['stat' => $st]); ?>
      </div>
    </div>
    <?php component('ui/clock-calendar', [
        'timezone'  => $S['settings']['timezone'] ?? 'Asia/Tokyo',
        'label'     => $S['settings']['clock_label'] ?? 'Tokyo, JP',
        'postDates' => $postDates,
    ]); ?>
  </div>
</section>
