<?php
/**
 * 共通ブートストラップ: セッション / JSONストア / 認証 / CSRF / ヘルパー
 */
declare(strict_types=1);

define('ROOT', dirname(__DIR__));
define('DATA_DIR', ROOT . '/data');
define('UPLOAD_DIR', ROOT . '/uploads');
define('PRIVATE_DIR', DATA_DIR . '/private'); // 会員限定ファイル (直接アクセス不可)

// ベースURL (サブディレクトリ設置にも対応)
$__script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
$__dir = rtrim(dirname($__script), '/');
if (preg_match('#/(admin|api)$#', $__dir)) $__dir = rtrim(dirname($__dir), '/');
define('BASE', $__dir === '.' ? '' : $__dir);

date_default_timezone_set('Asia/Tokyo');
require_once __DIR__ . '/icons.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => BASE . '/',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_name('PFSESSID');
    session_start();
}

/* ---------- JSON ストア ---------- */
function json_read(string $name, $default = [])
{
    $file = DATA_DIR . "/$name.json";
    if (!is_file($file)) return $default;
    $fp = fopen($file, 'r');
    if (!$fp) return $default;
    flock($fp, LOCK_SH);
    $raw = stream_get_contents($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    $data = json_decode((string)$raw, true);
    return is_array($data) ? $data : $default;
}

function json_write(string $name, $data): void
{
    $file = DATA_DIR . "/$name.json";
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) throw new RuntimeException('JSON エンコードに失敗しました');
    $fp = @fopen($file, 'c');
    if (!$fp) {
        throw new RuntimeException("data/$name.json に書き込めません。data フォルダの書き込み権限 (755 または 775) を確認してください。");
    }
    flock($fp, LOCK_EX);
    ftruncate($fp, 0);
    $ok = fwrite($fp, $json) !== false;
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    if (!$ok) throw new RuntimeException("data/$name.json の保存に失敗しました (ディスク容量を確認してください)。");
}

/** data フォルダが書き込み可能か */
function data_writable(): bool
{
    return is_dir(DATA_DIR) && is_writable(DATA_DIR);
}

/**
 * 初回起動: data.json が無ければ data.example.json から作成。
 * (アップデート時に zip を上書きしても、あなたのデータ・ユーザーは消えません)
 */
function ensure_data(): void
{
    $file = DATA_DIR . '/data.json';
    if (!is_file($file) && is_file(DATA_DIR . '/data.example.json') && data_writable()) {
        @copy(DATA_DIR . '/data.example.json', $file);
    }
    if (!is_dir(PRIVATE_DIR) && data_writable()) @mkdir(PRIVATE_DIR, 0755, true);
}

/** 配列に要素を追加 (排他ロック付き) */
function json_append(string $name, array $item): void
{
    $list = json_read($name, []);
    $list[] = $item;
    json_write($name, $list);
}

function site(): array
{
    static $s = null;
    if ($s === null) {
        ensure_data();
        $s = json_read('data', []) ?: json_read('data.example', []);
    }
    return $s;
}

/* ---------- コンポーネント ---------- */

/** トップページのセクション一覧 (key => 管理画面での表示名)。新しいセクションはここに追加 */
const SECTIONS = [
    'hero'       => 'ヒーロー',
    'about'      => '自己紹介 + 時計/カレンダー',
    'skills'     => 'スキル',
    'projects'   => '実績',
    'experience' => '経歴',
    'blog'       => 'ブログ',
    'contact'    => 'お問い合わせ',
];

/**
 * components/{name}.php を props 付きで描画する。
 * 例: component('ui/project-card', ['project' => $p]);
 * コンポーネント内では props が変数として使える ($project)。
 */
function component(string $name, array $props = []): void
{
    $file = ROOT . '/components/' . $name . '.php';
    if (!preg_match('#^[a-z0-9/_-]+$#', $name) || !is_file($file)) {
        echo "<!-- component not found: " . e($name) . " -->";
        return;
    }
    (static function (string $__file, array $__props): void {
        extract($__props, EXTR_SKIP);
        require $__file;
    })($file, $props);
}

/** 管理画面で設定された「表示順・表示/非表示」に従ったセクション key の配列 */
function enabled_sections(): array
{
    $cfg = site()['settings']['sections'] ?? [];
    if (!$cfg) return array_keys(SECTIONS);
    $out = [];
    foreach ($cfg as $s) {
        if (!empty($s['enabled']) && isset(SECTIONS[$s['key'] ?? ''])) $out[] = $s['key'];
    }
    return $out;
}

/** ナビに表示するセクション (hero 以外) */
function nav_sections(): array
{
    return array_values(array_filter(enabled_sections(), fn($k) => $k !== 'hero'));
}

/* ---------- ヘルパー ---------- */
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function url(string $path = ''): string { return BASE . '/' . ltrim($path, '/'); }
function asset(string $path): string
{
    $f = ROOT . '/' . ltrim($path, '/');
    $v = is_file($f) ? filemtime($f) : 1;
    return url($path) . '?v=' . $v;
}
/** 画像パス: 外部URLまたはアップロード相対パス */
function img(?string $p): string
{
    if (!$p) return '';
    return preg_match('#^https?://#', $p) ? $p : url($p);
}
function uid(): string { return bin2hex(random_bytes(6)); }

function redirect(string $path): never
{
    header('Location: ' . (preg_match('#^https?://#', $path) ? $path : url($path)));
    exit;
}

function json_out($data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function flash(?string $msg = null, string $type = 'ok')
{
    if ($msg !== null) { $_SESSION['flash'] = ['msg' => $msg, 'type' => $type]; return null; }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

/* ---------- CSRF ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_check(): bool
{
    $t = $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    return is_string($t) && hash_equals(csrf_token(), $t);
}

/* ---------- 認証 (管理者 / ユーザー) は includes/auth.php ---------- */

/** シンプルなレート制限 (セッション単位) */
function rate_limited(string $key, int $seconds): bool
{
    $now = time();
    $last = $_SESSION['rl'][$key] ?? 0;
    if ($now - $last < $seconds) return true;
    $_SESSION['rl'][$key] = $now;
    return false;
}

function client_ip(): string { return $_SERVER['REMOTE_ADDR'] ?? ''; }

/** ブログ本文用: 簡易Markdown → HTML (管理者入力のため HTML も許可) */
function render_content(string $src): string
{
    if (preg_match('/<(p|div|h[1-6]|ul|ol|pre|img|blockquote)\b/i', $src)) return $src; // 既にHTML
    $blocks = preg_split("/\n{2,}/", str_replace("\r", '', trim($src)));
    $out = '';
    foreach ($blocks as $b) {
        if (preg_match('/^```(\w*)\n(.*?)\n?```$/s', $b, $m)) {
            $out .= '<pre><code>' . e($m[2]) . '</code></pre>';
            continue;
        }
        $h = e($b);
        $h = preg_replace('/`([^`]+)`/', '<code>$1</code>', $h);
        $h = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $h);
        $h = preg_replace('/\[(.+?)\]\((https?:\/\/[^\s)]+)\)/', '<a href="$2" target="_blank" rel="noopener">$1</a>', $h);
        if (preg_match('/^(#{1,3}) (.+)$/', $h, $m)) {
            $lv = strlen($m[1]) + 1;
            $out .= "<h$lv>{$m[2]}</h$lv>";
        } elseif (preg_match('/^(- .+\n?)+$/', $h)) {
            $items = array_map(fn($l) => '<li>' . substr($l, 2) . '</li>', array_filter(explode("\n", $h)));
            $out .= '<ul>' . implode('', $items) . '</ul>';
        } elseif (str_starts_with($h, '&gt; ')) {
            $out .= '<blockquote>' . substr($h, 5) . '</blockquote>';
        } else {
            $out .= '<p>' . nl2br($h) . '</p>';
        }
    }
    return $out;
}

function format_date(?string $d): string
{
    if (!$d) return '';
    $t = strtotime($d);
    return $t ? date('Y.m.d', $t) : e($d);
}

/** 公開済みブログ記事 (新しい順) */
function published_posts(): array
{
    $posts = array_values(array_filter(site()['posts'] ?? [], fn($p) => !empty($p['published'])));
    usort($posts, fn($a, $b) => strcmp($b['date'] ?? '', $a['date'] ?? ''));
    return $posts;
}

ensure_data();
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/forms.php';
