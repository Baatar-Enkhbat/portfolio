<?php
/** ユーザーのアカウント設定 */
require __DIR__ . '/includes/bootstrap.php';
$me = current_user();
if (!$me) redirect('login.php?next=account.php');
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string)($_POST['name'] ?? ''));
    $company = trim((string)($_POST['company'] ?? ''));
    $cur = (string)($_POST['current'] ?? '');
    $new = (string)($_POST['new'] ?? '');
    if (!csrf_check()) $errors[] = 'セッションが切れました。';
    if ($name === '' || mb_strlen($name) > 50) $errors[] = 'お名前を1〜50文字で入力してください。';

    $users = json_read('users', []);
    foreach ($users as &$u) {
        if ($u['id'] !== $me['id']) continue;
        if ($new !== '') {
            if (!password_verify($cur, $u['password'])) $errors[] = '現在のパスワードが正しくありません。';
            elseif (strlen($new) < 8) $errors[] = '新しいパスワードは8文字以上にしてください。';
            else $u['password'] = password_hash($new, PASSWORD_DEFAULT);
        }
        $u['name'] = $name;
        $u['company'] = mb_substr($company, 0, 100);
    }
    unset($u);
    if (!$errors) {
        try { json_write('users', $users); flash('アカウント情報を更新しました'); redirect('account.php'); }
        catch (RuntimeException $ex) { $errors[] = $ex->getMessage(); }
    }
}

component('layout/auth-card', [
    'title' => 'アカウント', 'eyebrow' => 'Account', 'heading' => 'アカウント設定', 'errors' => $errors,
    'sub' => e($me['email']) . ' · 会員',
    'body' => function () use ($me) { ?>
      <form method="post" class="mt-6 grid gap-4">
        <?= csrf_field() ?>
        <?= input_field('name', 'お名前', 'text', $me['name'], ['required' => true, 'maxlength' => 50]) ?>
        <?= input_field('company', '会社名 (任意)', 'text', $me['company'] ?? '', ['maxlength' => 100]) ?>
        <p class="mt-2 text-xs font-semibold text-slate-500">パスワード変更 (変更する場合のみ入力)</p>
        <?= input_field('current', '現在のパスワード', 'password', '', ['autocomplete' => 'current-password']) ?>
        <?= input_field('new', '新しいパスワード', 'password', '', ['minlength' => 8, 'autocomplete' => 'new-password']) ?>
        <button class="btn-primary mt-2 w-full">保存</button>
      </form>
    <?php },
]);
