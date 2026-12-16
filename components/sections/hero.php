<?php /** ヒーロー: パーティクル背景 + タイピング + コードウィンドウ */
$S = site(); $P = $S['profile'] ?? []; ?>
<section id="hero" class="relative isolate flex min-h-svh items-center overflow-hidden pt-16">
  <div class="grid-bg absolute inset-0 -z-20"></div>
  <canvas data-particles class="absolute inset-0 -z-10 size-full"></canvas>
  <div class="pointer-events-none absolute top-10 -left-32 -z-10 size-96 animate-blob rounded-full bg-brand-400/25 blur-3xl"></div>
  <div class="pointer-events-none absolute -right-20 bottom-0 -z-10 size-[28rem] animate-blob rounded-full bg-violet-500/20 blur-3xl [animation-delay:-5s]"></div>

  <div class="container-x grid grid-cols-1 items-center gap-14 py-16 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,1fr)]">
    <div>
      <?php component('ui/status-badge', ['profile' => $P]); ?>
      <p class="reveal mt-6 font-mono text-sm text-slate-500">こんにちは、私は</p>
      <h1 class="reveal mt-2 text-5xl font-extrabold tracking-tight text-slate-900 sm:text-6xl lg:text-7xl dark:text-white"><?= e($P['name'] ?? '') ?></h1>
      <p class="reveal mt-4 font-mono text-xl text-slate-700 sm:text-2xl dark:text-slate-200">
        <span class="text-brand-600 dark:text-brand-400">&gt;</span>
        <span class="text-gradient font-bold" data-typed='<?= e(json_encode($P['roles'] ?? [], JSON_UNESCAPED_UNICODE)) ?>'><?= e(($P['roles'] ?? [''])[0] ?? '') ?></span><span class="ml-0.5 inline-block w-0.5 animate-blink bg-brand-500">&nbsp;</span>
      </p>
      <p class="reveal mt-6 max-w-xl text-base leading-relaxed text-pretty text-slate-600 dark:text-slate-400"><?= e($P['tagline'] ?? '') ?></p>
      <div class="reveal mt-9 flex flex-wrap gap-3">
        <a href="#projects" class="btn-primary">実績を見る <?= icon('arrow', 'size-4') ?></a>
        <?php component('ui/resume-button', ['variant' => 'ghost']); ?>
      </div>
      <?php component('ui/social-links', ['class' => 'reveal mt-10']); ?>
    </div>
    <?php component('ui/code-window', ['profile' => $P, 'skills' => $S['skills'] ?? []]); ?>
  </div>

  <a href="#about" class="absolute bottom-8 left-1/2 hidden -translate-x-1/2 flex-col items-center gap-2 font-mono text-[10px] tracking-widest text-slate-400 uppercase sm:flex">
    scroll <span class="h-10 w-px animate-pulse bg-linear-to-b from-slate-400 to-transparent"></span>
  </a>
</section>
