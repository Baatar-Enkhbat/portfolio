<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require ROOT . '/includes/mailer.php';
set_exception_handler(fn(Throwable $e) => json_out(['ok' => false, 'error' => 'サーバーエラー: ' . $e->getMessage()], 500));
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_out(['ok' => false, 'error' => 'Method not allowed'], 405);
if (!csrf_check()) json_out(['ok' => false, 'error' => 'セッションが切れました。ページを再読み込みしてください。'], 419);
if (!empty($_POST['website'])) json_out(['ok' => true, 'message' => '送信しました。']); // ハニーポット

$name = trim((string)($_POST['name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$subject = trim((string)($_POST['subject'] ?? '')) ?: 'お問い合わせ';
$message = trim((string)($_POST['message'] ?? ''));

if ($name === '' || mb_strlen($name) > 100) json_out(['ok' => false, 'error' => 'お名前を入力してください。'], 422);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) json_out(['ok' => false, 'error' => 'メールアドレスが正しくありません。'], 422);
if ($message === '' || mb_strlen($message) > 5000) json_out(['ok' => false, 'error' => 'メッセージを入力してください (5000文字以内)。'], 422);
if (mb_strlen($subject) > 200) $subject = mb_substr($subject, 0, 200);
if (rate_limited('contact', 60)) json_out(['ok' => false, 'error' => '連続送信はできません。1分ほどお待ちください。'], 429);

// 1) 保存 (メール送信に失敗しても管理画面で確認できる)
json_append('messages', [
    'id' => uid(), 'name' => $name, 'email' => $email, 'subject' => $subject,
    'message' => $message, 'date' => date('c'), 'ip' => client_ip(), 'read' => false,
]);

// 2) 管理者へ通知 + 自動返信
$c = mail_config();
$to = $c['to_email'] ?: (site()['profile']['email'] ?? '');
$sent = true;
if ($to) {
    $body = '<h2>新しいお問い合わせ</h2><p><b>名前:</b> ' . e($name) . '<br><b>メール:</b> ' . e($email) . '<br><b>件名:</b> ' . e($subject) . '</p><p>' . nl2br(e($message)) . '</p>';
    $sent = send_mail($to, '[Portfolio] ' . $subject, $body, $email);
    if ($sent && $c['autoreply']) {
        $owner = site()['profile']['name'] ?? '';
        send_mail($email, 'お問い合わせありがとうございます', '<p>' . e($name) . ' 様</p><p>お問い合わせいただきありがとうございます。内容を確認のうえ、改めてご連絡いたします。</p><hr><p style="color:#64748b">' . nl2br(e($message)) . '</p><p>— ' . e($owner) . '</p>');
    }
}
json_out(['ok' => true, 'message' => 'ありがとうございます！メッセージを受け付けました。']);
