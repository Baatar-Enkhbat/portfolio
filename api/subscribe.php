<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require ROOT . '/includes/mailer.php';
set_exception_handler(fn(Throwable $e) => json_out(['ok' => false, 'error' => 'サーバーエラー: ' . $e->getMessage()], 500));
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_out(['ok' => false, 'error' => 'Method not allowed'], 405);
if (!csrf_check()) json_out(['ok' => false, 'error' => 'ページを再読み込みしてください。'], 419);
if (!empty($_POST['website'])) json_out(['ok' => true, 'message' => '登録しました。']);

$email = strtolower(trim((string)($_POST['email'] ?? '')));
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) json_out(['ok' => false, 'error' => 'メールアドレスが正しくありません。'], 422);
if (rate_limited('subscribe', 15)) json_out(['ok' => false, 'error' => '少し時間をおいてお試しください。'], 429);

$subs = json_read('subscribers', []);
foreach ($subs as $s) if ($s['email'] === $email) json_out(['ok' => true, 'message' => '既に購読済みです。ありがとうございます！']);
$token = bin2hex(random_bytes(16));
$subs[] = ['id' => uid(), 'email' => $email, 'date' => date('c'), 'token' => $token];
json_write('subscribers', $subs);

$link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? '') . url('unsubscribe.php?t=' . $token);
send_mail($email, '購読ありがとうございます', '<p>ニュースレターへのご登録ありがとうございます。新しい記事や実績を公開した際にお知らせします。</p><p style="font-size:12px;color:#64748b">配信停止: <a href="' . e($link) . '">' . e($link) . '</a></p>');
json_out(['ok' => true, 'message' => '購読ありがとうございます！']);
