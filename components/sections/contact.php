<?php /** お問い合わせ @var int $num */
$P = site()['profile'] ?? []; ?>
<section id="contact" class="section bg-white/60 dark:bg-ink-900/50">
  <div class="container-x grid grid-cols-1 gap-12 lg:grid-cols-2">
    <div class="reveal">
      <?php component('ui/section-heading', ['num' => $num, 'en' => 'Contact', 'title' => 'お問い合わせ']); ?>
      <p class="mt-4 max-w-md leading-relaxed text-pretty text-slate-600 dark:text-slate-400"><?= e($P['contact_text'] ?? '') ?></p>
      <?php component('ui/social-links', ['variant' => 'button', 'class' => 'mt-8']); ?>
    </div>
    <?php component('ui/contact-form'); ?>
  </div>
</section>
