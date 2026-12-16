<?php
/** ユーザーのログアウト (管理者のセッションには影響しない) */
require __DIR__ . '/includes/bootstrap.php';
if (hash_equals(csrf_token(), (string)($_GET['t'] ?? ''))) {
    unset($_SESSION['uid']);
    session_regenerate_id(true);
    flash('ログアウトしました');
}
redirect('index.php');
