<?php
/**
 * 会員限定ファイルのダウンロード
 *   download.php?f=resume  → 履歴書 (管理画面 → プロフィール で設定)
 * ダウンロードしたユーザーは 管理画面 → 履歴書DL履歴 で確認できます。
 */
require __DIR__ . '/includes/bootstrap.php';

$P = site()['profile'] ?? [];
$path = (string)($P['resume'] ?? '');
if (($_GET['f'] ?? '') !== 'resume' || $path === '') { http_response_code(404); exit('Not found'); }

$membersOnly = $P['resume_members_only'] ?? true;
if ($membersOnly && !is_member()) {
    redirect('login.php?' . http_build_query(['next' => 'index.php', 'reason' => 'resume']));
}

if (preg_match('#^https?://#', $path)) redirect($path); // 外部URLの場合

// パス検証: data/private/ または uploads/ 配下のみ
$real = realpath(ROOT . '/' . $path);
$okDirs = array_filter([realpath(PRIVATE_DIR), realpath(UPLOAD_DIR)]);
$inside = $real && array_filter($okDirs, fn($d) => str_starts_with($real, $d . DIRECTORY_SEPARATOR));
if (!$inside || !is_file($real)) { http_response_code(404); exit('ファイルが見つかりません'); }

// ダウンロード履歴 (管理者自身のDLは記録しない)
if ($u = current_user()) {
    try {
        json_append('downloads', ['id' => uid(), 'user' => $u['id'], 'name' => $u['name'], 'email' => $u['email'],
                                  'company' => $u['company'] ?? '', 'file' => 'resume', 'date' => date('c')]);
    } catch (RuntimeException) { /* 記録失敗でもダウンロードは続行 */ }
}

$filename = '履歴書_' . preg_replace('/[\\\\\/:*?"<>|]/', '', $P['name'] ?? 'resume') . '.' . pathinfo($real, PATHINFO_EXTENSION);
header('Content-Type: ' . ((new finfo(FILEINFO_MIME_TYPE))->file($real) ?: 'application/octet-stream'));
header('Content-Length: ' . filesize($real));
header("Content-Disposition: attachment; filename=\"resume.pdf\"; filename*=UTF-8''" . rawurlencode($filename));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
readfile($real);
