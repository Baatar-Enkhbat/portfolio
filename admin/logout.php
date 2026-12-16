<?php
/** 管理者のログアウト (ユーザーのセッションには影響しない) */
require dirname(__DIR__) . '/includes/bootstrap.php';
if (hash_equals(csrf_token(), (string)($_GET['t'] ?? ''))) {
    unset($_SESSION['admin_id']);
    session_regenerate_id(true);
}
redirect('admin/login.php');
