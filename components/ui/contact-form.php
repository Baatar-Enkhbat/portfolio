<?php /** お問い合わせフォーム (PHPMailer / api/contact.php) */
$me = current_user(); ?>
<form class="reveal card grid gap-4 p-6 sm:p-8" data-ajax-form action="<?= url('api/contact.php') ?>" method="post">
  <?= csrf_field() ?>
  <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
  <div class="grid gap-4 sm:grid-cols-2">
    <div><label class="label" for="c-name">お名前 *</label><input id="c-name" class="input" name="name" required maxlength="100" autocomplete="name" value="<?= e($me['name'] ?? '') ?>"></div>
    <div><label class="label" for="c-email">メール *</label><input id="c-email" class="input" type="email" name="email" required maxlength="200" autocomplete="email" value="<?= e($me['email'] ?? '') ?>"></div>
  </div>
  <div><label class="label" for="c-subject">件名</label><input id="c-subject" class="input" name="subject" maxlength="200"></div>
  <div><label class="label" for="c-msg">メッセージ *</label><textarea id="c-msg" class="input min-h-36 field-sizing-content" name="message" required maxlength="5000"></textarea></div>
  <button class="btn-primary justify-self-start"><?= icon('send', 'size-4') ?>送信する</button>
  <p class="text-sm" data-form-msg role="status"></p>
</form>
