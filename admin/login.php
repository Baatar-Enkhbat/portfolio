<?php
/**
 * 管理者ログイン (ユーザーログインとは完全に別)
 *  - 管理者が0人      → 初回セットアップ (管理者アカウント作成)
 *  - data/reset-admin.txt がある → パスワード再設定モード (FTPでファイルを置く)
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
if (is_admin() && !admin_reset_requested()) redirect('admin/');

$setup = admin_setup_needed();
$reset = !$setup && admin_reset_requested();
$errors = array_filter([storage_error()]);
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$errors) {
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $pass = (string)($_POST['password'] ?? '');

    if (!csrf_check()) {
        $errors[] = 'セッションが切れました。ページを再読み込みしてください。';
    } elseif ($setup || $reset) {
        // ---- 作成 / 再設定 ----
        $name = trim((string)($_POST['name'] ?? '')) ?: 'Admin';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'メールアドレスの形式が正しくありません。';
        if (strlen($pass) < 10) $errors[] = '管理者パスワードは10文字以上にしてください。';
        if ($pass !== (string)($_POST['password2'] ?? '')) $errors[] = 'パスワードが一致しません。';
        if (!$errors) {
            try {
                $admins = json_read('admins', []);
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                $found = false;
                foreach ($admins as &$a) if ($a['email'] === $email) { $a['password'] = $hash; $a['name'] = $name; $found = true; $id = $a['id']; }
                unset($a);
                if (!$found) { $id = uid(); $admins[] = ['id' => $id, 'name' => $name, 'email' => $email, 'password' => $hash, 'created' => date('c')]; }
                json_write('admins', $admins);
                if ($reset && !@unlink(DATA_DIR . '/reset-admin.txt')) {
                    flash('パスワードを再設定しました。必ず FTP で data/reset-admin.txt を削除してください！', 'err');
                } else {
                    flash($setup ? '管理者アカウントを作成しました' : 'パスワードを再設定しました');
                }
                login_success('admin', 'admin_id', $id);
                redirect('admin/');
            } catch (RuntimeException $ex) { $errors[] = $ex->getMessage(); }
        }
    } elseif (login_locked('admin')) {
        $errors[] = 'ログインの失敗が続いたため、5分間ロックしています。';
    } else {
        // ---- 通常ログイン ----
        $a = find_by('admins', 'email', $email);
        if ($a && password_verify($pass, $a['password'])) {
            login_success('admin', 'admin_id', $a['id']);
            redirect('admin/');
        }
        login_failed('admin');
        $errors[] = 'メールアドレスまたはパスワードが正しくありません。';
    }
}

$mode = $setup ? 'setup' : ($reset ? 'reset' : 'login');
component('layout/auth-card', [
    'bare' => true,
    'title' => '管理者ログイン',
    'eyebrow' => 'Admin',
    'heading' => ['setup' => '管理者アカウントの作成', 'reset' => '管理者パスワードの再設定', 'login' => '管理者ログイン'][$mode],
    'notice' => [
        'setup' => '初回セットアップです。ここで作成したアカウントで管理画面にログインします。',
        'reset' => '<code>data/reset-admin.txt</code> が検出されました。新しいパスワードを設定してください (既存のメールアドレスを入力するとそのアカウントを更新します)。',
        'login' => '',
    ][$mode],
    'errors' => $errors,
    'sub' => $mode === 'login' ? 'パスワードを忘れた場合: FTP で <code>data/reset-admin.txt</code> (空のファイル) を作成してこのページを再読み込み' : '',
    'body' => function () use ($mode, $email) { ?>
      <form method="post" class="mt-6 grid gap-4">
        <?= csrf_field() ?>
        <?php if ($mode !== 'login'): ?><?= input_field('name', '表示名', 'text', '', ['maxlength' => 50, 'placeholder' => 'Admin']) ?><?php endif; ?>
        <?= input_field('email', 'メールアドレス', 'email', $email, ['required' => true, 'autocomplete' => 'username', 'autofocus' => true]) ?>
        <?= input_field('password', $mode === 'login' ? 'パスワード' : 'パスワード (10文字以上)', 'password', '', ['required' => true, 'autocomplete' => $mode === 'login' ? 'current-password' : 'new-password'] + ($mode === 'login' ? [] : ['minlength' => 10])) ?>
        <?php if ($mode !== 'login'): ?><?= input_field('password2', 'パスワード (確認)', 'password', '', ['required' => true, 'minlength' => 10, 'autocomplete' => 'new-password']) ?><?php endif; ?>
        <button class="btn-primary mt-2 w-full"><?= $mode === 'login' ? 'ログイン' : '保存してログイン' ?></button>
        <a href="<?= url('index.php') ?>" class="text-center text-xs text-slate-500 hover:text-brand-600">← サイトに戻る</a>
      </form>
    <?php },
]);
