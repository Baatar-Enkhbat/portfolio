<?php
/** ユーザー (会員) 登録 — 会員になると履歴書ダウンロード・会員限定記事・コメントが利用可能 */
require __DIR__ . '/includes/bootstrap.php';
if (current_user()) redirect('index.php');

$next = safe_next($_GET['next'] ?? $_POST['next'] ?? '');
$reason = (string)($_GET['reason'] ?? $_POST['reason'] ?? '');
$errors = array_filter([storage_error()]);
$name = $email = $company = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$errors) {
    $name = trim((string)($_POST['name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $company = trim((string)($_POST['company'] ?? ''));
    $pass = (string)($_POST['password'] ?? '');

    if (!csrf_check()) $errors[] = 'セッションが切れました。もう一度お試しください。';
    if (!empty($_POST['website'])) $errors[] = '不正な送信です。';
    if ($name === '' || mb_strlen($name) > 50) $errors[] = 'お名前を1〜50文字で入力してください。';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'メールアドレスの形式が正しくありません。';
    if (mb_strlen($company) > 100) $errors[] = '会社名は100文字以内で入力してください。';
    if (strlen($pass) < 8) $errors[] = 'パスワードは8文字以上にしてください。';
    if ($pass !== (string)($_POST['password2'] ?? '')) $errors[] = 'パスワードが一致しません。';
    if (!$errors && find_by('users', 'email', $email)) $errors[] = 'このメールアドレスは既に登録されています。ログインしてください。';
    if (!$errors && rate_limited('register', 30)) $errors[] = '少し時間をおいてから再度お試しください。';

    if (!$errors) {
        try {
            $user = ['id' => uid(), 'name' => $name, 'email' => $email, 'company' => $company,
                     'password' => password_hash($pass, PASSWORD_DEFAULT), 'created' => date('c')];
            json_append('users', $user);
            login_success('user', 'uid', $user['id']);
            flash($reason === 'resume' ? '登録が完了しました。履歴書をダウンロードできます 📄' : '登録が完了しました。ようこそ！');
            redirect($next ?: 'index.php');
        } catch (RuntimeException $ex) {
            $errors[] = $ex->getMessage();
        }
    }
}

component('layout/auth-card', [
    'title' => '新規登録', 'eyebrow' => 'Sign up', 'heading' => '無料会員登録', 'errors' => $errors,
    'notice' => '会員になると <strong>履歴書のダウンロード</strong>・<strong>会員限定記事</strong>・<strong>ブログへのコメント</strong> が利用できます。',
    'sub' => '既にアカウントをお持ちの方は <a class="font-semibold text-brand-600 dark:text-brand-400" href="' . url('login.php?' . http_build_query(array_filter(['next' => $next, 'reason' => $reason]))) . '">ログイン</a>',
    'body' => function () use ($name, $email, $company, $next, $reason) { ?>
      <form method="post" class="mt-6 grid gap-4">
        <?= csrf_field() ?>
        <input type="hidden" name="next" value="<?= e($next) ?>"><input type="hidden" name="reason" value="<?= e($reason) ?>">
        <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
        <?= input_field('name', 'お名前', 'text', $name, ['required' => true, 'maxlength' => 50, 'autocomplete' => 'name']) ?>
        <?= input_field('email', 'メールアドレス', 'email', $email, ['required' => true, 'autocomplete' => 'email']) ?>
        <?= input_field('company', '会社名 (任意・採用ご担当の方)', 'text', $company, ['maxlength' => 100, 'autocomplete' => 'organization']) ?>
        <?= input_field('password', 'パスワード (8文字以上)', 'password', '', ['required' => true, 'minlength' => 8, 'autocomplete' => 'new-password']) ?>
        <?= input_field('password2', 'パスワード (確認)', 'password', '', ['required' => true, 'minlength' => 8, 'autocomplete' => 'new-password']) ?>
        <button class="btn-primary mt-2 w-full">登録する</button>
      </form>
    <?php },
]);
