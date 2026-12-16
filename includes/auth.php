<?php
/**
 * 認証: 管理者とユーザーは完全に別管理
 *   管理者 → data/admins.json  / セッションキー admin_id / ログイン: admin/login.php
 *   ユーザー → data/users.json  / セッションキー uid      / ログイン: login.php
 */
declare(strict_types=1);

/* ---------- ユーザー (会員) ---------- */
function find_by(string $store, string $field, string $value): ?array
{
    foreach (json_read($store, []) as $row) {
        if (($row[$field] ?? null) === $value) return $row;
    }
    return null;
}

function current_user(): ?array
{
    static $cache = false;
    if ($cache !== false) return $cache;
    $id = $_SESSION['uid'] ?? '';
    $u = $id ? find_by('users', 'id', $id) : null;
    if (!$u) unset($_SESSION['uid']);
    else unset($u['password']);
    return $cache = $u;
}

/* ---------- 管理者 ---------- */
function current_admin(): ?array
{
    static $cache = false;
    if ($cache !== false) return $cache;
    $id = $_SESSION['admin_id'] ?? '';
    $a = $id ? find_by('admins', 'id', $id) : null;
    if (!$a) unset($_SESSION['admin_id']);
    else unset($a['password']);
    return $cache = $a;
}

function is_admin(): bool { return current_admin() !== null; }

/** 会員限定コンテンツを見られるか (ログインユーザー or 管理者) */
function is_member(): bool { return current_user() !== null || is_admin(); }

/** 表示名 (コメント等で使用) */
function viewer(): ?array
{
    if ($u = current_user()) return ['id' => $u['id'], 'name' => $u['name'], 'email' => $u['email'], 'admin' => false];
    if ($a = current_admin()) return ['id' => 'admin:' . $a['id'], 'name' => $a['name'], 'email' => $a['email'], 'admin' => true];
    return null;
}

function require_admin(bool $api = false): void
{
    if (is_admin()) return;
    if ($api) json_out(['ok' => false, 'error' => '管理者としてログインしてください'], 403);
    redirect('admin/login.php');
}

/** 管理者がまだ1人もいないか (初回セットアップ) */
function admin_setup_needed(): bool { return count(json_read('admins', [])) === 0; }

/** FTP で data/reset-admin.txt を置くと管理者パスワードを再設定できる */
function admin_reset_requested(): bool { return is_file(DATA_DIR . '/reset-admin.txt'); }

/* ---------- ログイン試行制限 (5回失敗で5分ロック) ---------- */
function login_locked(string $scope): bool
{
    $f = $_SESSION["fail_$scope"] ?? ['n' => 0, 't' => 0];
    if ($f['n'] >= 5 && time() - $f['t'] < 300) return true;
    if ($f['n'] >= 5) unset($_SESSION["fail_$scope"]); // ロック期限切れ → リセット
    return false;
}
function login_failed(string $scope): void
{
    $f = $_SESSION["fail_$scope"] ?? ['n' => 0, 't' => 0];
    $_SESSION["fail_$scope"] = ['n' => $f['n'] + 1, 't' => time()];
    usleep(400000);
}
function login_success(string $scope, string $sessionKey, string $id): void
{
    session_regenerate_id(true);
    $_SESSION[$sessionKey] = $id;
    unset($_SESSION["fail_$scope"]);
}

/**
 * 旧バージョン互換: users.json の role=admin を admins.json に移行
 * (旧版では最初の登録者が users.json 内で管理者になっていた)
 */
function migrate_admins(): void
{
    if (!data_writable() || is_file(DATA_DIR . '/admins.json')) return;
    $users = json_read('users', []);
    $admins = array_values(array_filter($users, fn($u) => ($u['role'] ?? '') === 'admin'));
    if (!$admins) return;
    $rest = array_values(array_filter($users, fn($u) => ($u['role'] ?? '') !== 'admin'));
    json_write('admins', array_map(fn($a) => array_diff_key($a, ['role' => 1]), $admins));
    json_write('users', $rest);
}
migrate_admins();
