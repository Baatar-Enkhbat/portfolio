<?php
/** ユーザー (会員) ログイン — 管理者は admin/login.php */
require __DIR__ . '/includes/bootstrap.php';
if (current_user()) redirect('index.php');

$next = safe_next($_GET['next'] ?? $_POST['next'] ?? '');
$reason = (string)($_GET['reason'] ?? $_POST['reason'] ?? '');
$errors = array_filter([storage_error()]);
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$errors) {
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $pass = (string)($_POST['password'] ?? '');

    if (!csrf_check()) $errors[] = 'セッションが切れました。ページを再読み込みしてもう一度お試しください。';
    elseif (login_locked('user')) $errors[] = 'ログインの失敗が続いたため、5分間ロックしています。';
    else {
        $u = find_by('users', 'email', $email);
        if ($u && password_verify($pass, $u['password'])) {
            login_success('user', 'uid', $u['id']);
            flash($reason === 'resume' ? 'ログインしました。履歴書をダウンロードできます 📄' : 'ようこそ、' . $u['name'] . ' さん');
            redirect($next ?: 'index.php');
        }
        login_failed('user');
        $errors[] = $u ? 'パスワードが正しくありません。' : 'このメールアドレスは登録されていません。';
    }
}

$notice = match ($reason) {
    'resume'  => '📄 履歴書のダウンロードは<strong>会員限定</strong>です。ログインまたは無料登録してください。',
    'members' => '🔒 この記事は<strong>会員限定</strong>です。ログインまたは無料登録してください。',
    default   => '',
};
$q = http_build_query(array_filter(['next' => $next, 'reason' => $reason]));

component('layout/auth-card', [
    'title' => 'ログイン', 'eyebrow' => 'Sign in', 'heading' => 'ログイン', 'errors' => $errors, 'notice' => $notice,
    'sub' => 'アカウントをお持ちでない方は <a class="font-semibold text-brand-600 dark:text-brand-400" href="' . url('register.php' . ($q ? "?$q" : '')) . '">無料登録</a>',
    'body' => function () use ($email, $next, $reason) { ?>
      <form method="post" class="mt-6 grid gap-4">
        <?= csrf_field() ?>
        <input type="hidden" name="next" value="<?= e($next) ?>"><input type="hidden" name="reason" value="<?= e($reason) ?>">
        <?= input_field('email', 'メールアドレス', 'email', $email, ['required' => true, 'autocomplete' => 'email', 'autofocus' => true]) ?>
        <?= input_field('password', 'パスワード', 'password', '', ['required' => true, 'autocomplete' => 'current-password']) ?>
        <button class="btn-primary mt-2 w-full">ログイン</button>
      </form>
    <?php },
]);
