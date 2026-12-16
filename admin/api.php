<?php
/** 管理画面 API (管理者のみ) */
require dirname(__DIR__) . '/includes/bootstrap.php';
require __DIR__ . '/schema.php';
require_admin(true);
ensure_data();
set_exception_handler(fn(Throwable $e) => json_out(['ok' => false, 'error' => $e->getMessage()], 500));

$action = (string)($_GET['action'] ?? '');
$method = $_SERVER['REQUEST_METHOD'];

// GET 系 (読み取り / ダウンロード)
if ($method === 'GET') {
    switch ($action) {
        case 'load':
            $mail = json_read('mail', []);
            $mail['pass'] = !empty($mail['pass']) ? '********' : '';
            $users = array_map(function ($u) { unset($u['password']); return $u; }, json_read('users', []));
            $dl = json_read('downloads', []);
            foreach ($users as &$u) $u['downloads'] = count(array_filter($dl, fn($d) => $d['user'] === $u['id']));
            unset($u);
            $subs = array_map(function ($s) { unset($s['token']); return $s; }, json_read('subscribers', []));
            json_out([
                'ok' => true,
                'data' => site(),
                'schema' => admin_schema(),
                'mail' => $mail,
                'messages' => array_reverse(json_read('messages', [])),
                'subscribers' => array_reverse($subs),
                'users' => $users,
                'comments' => array_reverse(json_read('comments', [])),
                'downloads' => array_reverse(json_read('downloads', [])),
                'admin' => current_admin(),
                'writable' => data_writable(),
            ]);
        case 'export_subscribers':
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="subscribers-' . date('Ymd') . '.csv"');
            echo "\xEF\xBB\xBF" . "email,date\n";
            foreach (json_read('subscribers', []) as $s) echo '"' . str_replace('"', '""', $s['email']) . '",' . $s['date'] . "\n";
            exit;
        case 'backup':
            header('Content-Type: application/json; charset=utf-8');
            header('Content-Disposition: attachment; filename="data-' . date('Ymd-His') . '.json"');
            readfile(DATA_DIR . '/data.json');
            exit;
    }
    json_out(['ok' => false, 'error' => 'Unknown action'], 400);
}

// POST 系 (CSRF 必須)
if (!csrf_check()) json_out(['ok' => false, 'error' => 'CSRFトークンが無効です。再読み込みしてください。'], 419);
$body = json_decode(file_get_contents('php://input') ?: '[]', true);
if (!is_array($body)) $body = $_POST;

/** 配列リストの要素を id で操作 */
function list_mutate(string $file, string $id, callable $fn): void
{
    $list = json_read($file, []);
    $out = [];
    foreach ($list as $it) {
        if (($it['id'] ?? '') === $id) { $r = $fn($it); if ($r !== null) $out[] = $r; }
        else $out[] = $it;
    }
    json_write($file, $out);
}

switch ($action) {
    case 'save':
        $section = (string)($body['section'] ?? '');
        $clean = clean_section($section, $body['value'] ?? null);
        if ($clean === null) json_out(['ok' => false, 'error' => '不明なセクション'], 400);
        $data = json_read('data', []);
        $data[$section] = $clean;
        json_write('data', $data);
        json_out(['ok' => true, 'value' => $clean]);

    case 'import':
        $d = $body['data'] ?? null;
        if (!is_array($d) || !isset($d['profile'])) json_out(['ok' => false, 'error' => '正しい data.json ではありません'], 422);
        copy(DATA_DIR . '/data.json', DATA_DIR . '/data.backup-' . date('Ymd-His') . '.json');
        $new = [];
        foreach (array_keys(admin_schema()) as $k) $new[$k] = clean_section($k, $d[$k] ?? []);
        json_write('data', $new);
        json_out(['ok' => true]);

    case 'upload':
        $f = $_FILES['file'] ?? null;
        if (!$f || $f['error'] !== UPLOAD_ERR_OK) json_out(['ok' => false, 'error' => 'アップロードに失敗しました (コード ' . ($f['error'] ?? '-') . ')'], 400);
        if ($f['size'] > 8 * 1024 * 1024) json_out(['ok' => false, 'error' => 'ファイルは8MB以下にしてください'], 413);
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif', 'application/pdf' => 'pdf'];
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        if (!isset($allowed[$mime])) json_out(['ok' => false, 'error' => '対応していない形式です (jpg/png/webp/gif/pdf)'], 415);
        $ext = $allowed[$mime];
        $private = !empty($_POST['private']);
        $dir = $private ? PRIVATE_DIR : UPLOAD_DIR . '/' . ($ext === 'pdf' ? 'files' : 'img');
        $rel = $private ? 'data/private' : 'uploads/' . ($ext === 'pdf' ? 'files' : 'img');
        if (!is_dir($dir) && !@mkdir($dir, 0755, true)) json_out(['ok' => false, 'error' => "$rel フォルダを作成できません (書き込み権限を確認)"], 500);
        $base = slugify(pathinfo($f['name'], PATHINFO_FILENAME)) ?: 'file';
        $name = $base . '-' . substr(uid(), 0, 6) . '.' . $ext;
        if (!move_uploaded_file($f['tmp_name'], "$dir/$name")) json_out(['ok' => false, 'error' => "保存できませんでした ($rel の書き込み権限を確認)"], 500);
        json_out(['ok' => true, 'path' => "$rel/$name", 'url' => $private ? url('download.php?f=resume') : url("$rel/$name")]);

    case 'save_mail':
        $cur = json_read('mail', []);
        $m = [
            'host' => trim((string)($body['host'] ?? '')),
            'port' => (int)($body['port'] ?? 587) ?: 587,
            'user' => trim((string)($body['user'] ?? '')),
            'pass' => ($body['pass'] ?? '') === '********' ? ($cur['pass'] ?? '') : (string)($body['pass'] ?? ''),
            'secure' => in_array($body['secure'] ?? '', ['tls', 'ssl', 'none'], true) ? $body['secure'] : 'tls',
            'from_email' => trim((string)($body['from_email'] ?? '')),
            'from_name' => trim((string)($body['from_name'] ?? '')),
            'to_email' => trim((string)($body['to_email'] ?? '')),
            'autoreply' => !empty($body['autoreply']),
        ];
        json_write('mail', $m);
        json_out(['ok' => true]);

    case 'test_mail':
        require ROOT . '/includes/mailer.php';
        $c = mail_config();
        $to = $c['to_email'] ?: (current_admin()['email'] ?? '');
        $err = null;
        $ok = send_mail($to, 'テストメール', '<p>PHPMailer の設定は正常です ✅</p><p>' . date('Y-m-d H:i:s') . '</p>', null, $err);
        json_out($ok ? ['ok' => true, 'message' => "$to に送信しました"] : ['ok' => false, 'error' => '送信失敗: ' . $err]);

    case 'message_read':
        list_mutate('messages', (string)($body['id'] ?? ''), function ($m) use ($body) { $m['read'] = !empty($body['read']); return $m; });
        json_out(['ok' => true]);
    case 'message_delete':
        list_mutate('messages', (string)($body['id'] ?? ''), fn() => null);
        json_out(['ok' => true]);
    case 'subscriber_delete':
        list_mutate('subscribers', (string)($body['id'] ?? ''), fn() => null);
        json_out(['ok' => true]);
    case 'comment_delete':
        list_mutate('comments', (string)($body['id'] ?? ''), fn() => null);
        json_out(['ok' => true]);

    case 'user_delete':
        list_mutate('users', (string)($body['id'] ?? ''), fn() => null);
        json_out(['ok' => true]);

    case 'user_reset':
        // 会員がパスワードを忘れた場合: 仮パスワードを発行して管理者がユーザーに伝える
        $temp = substr(strtr(base64_encode(random_bytes(9)), '+/', 'xy'), 0, 12);
        list_mutate('users', (string)($body['id'] ?? ''), function ($u) use ($temp) { $u['password'] = password_hash($temp, PASSWORD_DEFAULT); return $u; });
        json_out(['ok' => true, 'temp' => $temp]);

    case 'download_delete':
        list_mutate('downloads', (string)($body['id'] ?? ''), fn() => null);
        json_out(['ok' => true]);

    case 'admin_account':
        $me = current_admin();
        $name = trim((string)($body['name'] ?? ''));
        $email = strtolower(trim((string)($body['email'] ?? '')));
        $cur = (string)($body['current'] ?? '');
        $new = (string)($body['new'] ?? '');
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) json_out(['ok' => false, 'error' => '名前とメールアドレスを正しく入力してください'], 422);
        $admins = json_read('admins', []);
        foreach ($admins as &$a) {
            if ($a['id'] !== $me['id']) continue;
            if (!password_verify($cur, $a['password'])) json_out(['ok' => false, 'error' => '現在のパスワードが正しくありません'], 422);
            if ($new !== '') {
                if (strlen($new) < 10) json_out(['ok' => false, 'error' => '新しいパスワードは10文字以上にしてください'], 422);
                $a['password'] = password_hash($new, PASSWORD_DEFAULT);
            }
            $a['name'] = $name;
            $a['email'] = $email;
        }
        unset($a);
        json_write('admins', $admins);
        json_out(['ok' => true]);
}
json_out(['ok' => false, 'error' => 'Unknown action'], 400);
