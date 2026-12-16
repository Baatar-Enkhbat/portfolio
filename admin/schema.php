<?php
/**
 * 管理画面のスキーマ (フォーム生成とサーバー側バリデーションの両方で使用)
 * type: text | textarea | markdown | number | range | bool | tags | select | date | url | image | file | sections
 */
const SOCIAL_ICONS = ['github', 'linkedin', 'x', 'facebook', 'instagram', 'youtube', 'qiita', 'zenn', 'mail', 'link'];

function admin_schema(): array
{
    return [
        'settings' => ['label' => 'サイト設定', 'kind' => 'object', 'fields' => [
            ['key' => 'site_title', 'label' => 'サイトタイトル', 'type' => 'text'],
            ['key' => 'meta_description', 'label' => 'メタ説明 (SEO)', 'type' => 'textarea'],
            ['key' => 'timezone', 'label' => '時計のタイムゾーン', 'type' => 'select', 'options' => ['Asia/Tokyo', 'Asia/Ulaanbaatar', 'Asia/Seoul', 'Asia/Shanghai', 'UTC', 'Europe/London', 'America/New_York', 'America/Los_Angeles']],
            ['key' => 'clock_label', 'label' => '時計ラベル', 'type' => 'text', 'placeholder' => 'Tokyo, JP'],
            ['key' => 'sections', 'label' => 'トップページのセクション (表示/非表示・並び順)', 'type' => 'sections', 'options' => SECTIONS],
        ]],
        'profile' => ['label' => 'プロフィール', 'kind' => 'object', 'fields' => [
            ['key' => 'name', 'label' => '名前 (表示用)', 'type' => 'text'],
            ['key' => 'name_en', 'label' => '名前 (英字)', 'type' => 'text'],
            ['key' => 'title', 'label' => '肩書き', 'type' => 'text'],
            ['key' => 'roles', 'label' => 'タイピング表示する役職 (Enterで追加)', 'type' => 'tags'],
            ['key' => 'tagline', 'label' => 'キャッチコピー', 'type' => 'textarea'],
            ['key' => 'bio', 'label' => '自己紹介文', 'type' => 'textarea', 'rows' => 6],
            ['key' => 'location', 'label' => '所在地', 'type' => 'text'],
            ['key' => 'email', 'label' => '公開メールアドレス', 'type' => 'text'],
            ['key' => 'avatar', 'label' => 'プロフィール画像', 'type' => 'image'],
            ['key' => 'resume', 'label' => '履歴書 (PDF) — 非公開フォルダに保存され、download.php 経由で配布', 'type' => 'file', 'accept' => '.pdf', 'private' => true],
            ['key' => 'resume_members_only', 'label' => '履歴書のダウンロードを会員 (ログインユーザー) 限定にする', 'type' => 'bool'],
            ['key' => 'available', 'label' => '「転職活動中」バッジを表示', 'type' => 'bool'],
            ['key' => 'available_text', 'label' => 'バッジの文言', 'type' => 'text'],
            ['key' => 'contact_text', 'label' => 'お問い合わせ欄の説明', 'type' => 'textarea'],
        ]],
        'stats' => ['label' => '数値実績', 'kind' => 'list', 'title' => 'label', 'fields' => [
            ['key' => 'label', 'label' => 'ラベル', 'type' => 'text'],
            ['key' => 'value', 'label' => '数値', 'type' => 'number'],
            ['key' => 'suffix', 'label' => '単位 (任意)', 'type' => 'text'],
        ]],
        'skills' => ['label' => 'スキル', 'kind' => 'list', 'title' => 'name', 'fields' => [
            ['key' => 'name', 'label' => 'スキル名', 'type' => 'text'],
            ['key' => 'category', 'label' => 'カテゴリー', 'type' => 'text', 'placeholder' => 'Frontend / Backend / Tools'],
            ['key' => 'level', 'label' => '習熟度 %', 'type' => 'range'],
        ]],
        'projects' => ['label' => '実績', 'kind' => 'list', 'title' => 'title', 'fields' => [
            ['key' => 'title', 'label' => 'タイトル', 'type' => 'text'],
            ['key' => 'category', 'label' => 'カテゴリー', 'type' => 'text'],
            ['key' => 'date', 'label' => '日付', 'type' => 'date'],
            ['key' => 'description', 'label' => '内容', 'type' => 'textarea', 'rows' => 4],
            ['key' => 'tags', 'label' => '使用スキル (Enterで追加)', 'type' => 'tags'],
            ['key' => 'image', 'label' => 'サムネイル画像', 'type' => 'image'],
            ['key' => 'url', 'label' => 'デモURL', 'type' => 'url'],
            ['key' => 'github', 'label' => 'GitHub URL', 'type' => 'url'],
            ['key' => 'featured', 'label' => 'おすすめ (Featured)', 'type' => 'bool'],
        ]],
        'experience' => ['label' => '経歴', 'kind' => 'list', 'title' => 'title', 'fields' => [
            ['key' => 'type', 'label' => '種類', 'type' => 'select', 'options' => ['work', 'education'], 'optionLabels' => ['職歴', '学歴']],
            ['key' => 'title', 'label' => '役職 / 学位', 'type' => 'text'],
            ['key' => 'org', 'label' => '会社 / 学校', 'type' => 'text'],
            ['key' => 'start', 'label' => '開始 (例: 2022.04)', 'type' => 'text'],
            ['key' => 'end', 'label' => '終了 (空欄=現在)', 'type' => 'text'],
            ['key' => 'description', 'label' => '内容', 'type' => 'textarea', 'rows' => 4],
            ['key' => 'skills', 'label' => 'スキル', 'type' => 'tags'],
        ]],
        'posts' => ['label' => 'ブログ', 'kind' => 'list', 'title' => 'title', 'fields' => [
            ['key' => 'title', 'label' => 'タイトル', 'type' => 'text'],
            ['key' => 'slug', 'label' => 'スラッグ (URL用・英数字とハイフン)', 'type' => 'text'],
            ['key' => 'date', 'label' => '公開日', 'type' => 'date'],
            ['key' => 'tags', 'label' => 'タグ', 'type' => 'tags'],
            ['key' => 'excerpt', 'label' => '概要', 'type' => 'textarea'],
            ['key' => 'cover', 'label' => 'カバー画像', 'type' => 'image'],
            ['key' => 'content', 'label' => '本文 (Markdown または HTML)', 'type' => 'markdown'],
            ['key' => 'published', 'label' => '公開する', 'type' => 'bool'],
            ['key' => 'members_only', 'label' => '会員限定記事 (ログインユーザーのみ全文表示)', 'type' => 'bool'],
        ]],
        'socials' => ['label' => 'SNSリンク', 'kind' => 'list', 'title' => 'name', 'fields' => [
            ['key' => 'name', 'label' => '表示名', 'type' => 'text'],
            ['key' => 'icon', 'label' => 'アイコン', 'type' => 'select', 'options' => SOCIAL_ICONS],
            ['key' => 'url', 'label' => 'URL', 'type' => 'url'],
        ]],
    ];
}

function clean_field(array $f, $v)
{
    switch ($f['type']) {
        case 'number': return is_numeric($v) ? $v + 0 : 0;
        case 'range':  return max(0, min(100, (int)$v));
        case 'bool':   return (bool)$v;
        case 'tags':
            $arr = is_array($v) ? $v : explode(',', (string)$v);
            return array_values(array_filter(array_map(fn($t) => mb_substr(trim((string)$t), 0, 60), $arr), 'strlen'));
        case 'select': return in_array($v, $f['options'], true) ? $v : $f['options'][0];
        case 'date':   return preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)$v) ? $v : date('Y-m-d');
        case 'url':
            $v = trim((string)$v);
            return ($v === '' || preg_match('#^(https?://|mailto:)#i', $v)) ? mb_substr($v, 0, 500) : 'https://' . ltrim($v, '/');
        case 'image':
        case 'file':
            $v = trim((string)$v);
            return ($v === '' || preg_match('#^(https?://|uploads/|data/private/)#', $v)) && !str_contains($v, '..') ? $v : '';
        case 'sections':
            // 既知のセクションのみ・指定順を保持し、足りないものは末尾に追加
            $out = [];
            foreach ((is_array($v) ? $v : []) as $row) {
                $k = $row['key'] ?? '';
                if (isset(SECTIONS[$k]) && !isset($out[$k])) $out[$k] = ['key' => $k, 'enabled' => !empty($row['enabled'])];
            }
            foreach (array_keys(SECTIONS) as $k) $out[$k] ??= ['key' => $k, 'enabled' => true];
            return array_values($out);
        case 'markdown': return mb_substr((string)$v, 0, 200000);
        case 'textarea': return mb_substr(trim((string)$v), 0, 20000);
        default:         return mb_substr(trim((string)$v), 0, 500);
    }
}

function clean_object(array $fields, $in): array
{
    $in = is_array($in) ? $in : [];
    $out = [];
    foreach ($fields as $f) $out[$f['key']] = clean_field($f, $in[$f['key']] ?? null);
    return $out;
}

function slugify(string $s): string
{
    $s = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $s), '-'));
    return substr($s, 0, 80);
}

function clean_section(string $name, $input)
{
    $sc = admin_schema()[$name] ?? null;
    if (!$sc) return null;
    if ($sc['kind'] === 'object') return clean_object($sc['fields'], $input);

    $out = [];
    $slugs = [];
    foreach ((is_array($input) ? $input : []) as $item) {
        if (!is_array($item)) continue;
        $row = ['id' => preg_match('/^[a-f0-9]{6,32}$/', (string)($item['id'] ?? '')) ? $item['id'] : uid()];
        $row += clean_object($sc['fields'], $item);
        if ($name === 'posts') {
            $slug = slugify($row['slug'] ?: $row['title']) ?: 'post-' . $row['id'];
            while (in_array($slug, $slugs, true)) $slug .= '-' . substr(uid(), 0, 4);
            $slugs[] = $row['slug'] = $slug;
        }
        $out[] = $row;
    }
    return $out;
}
