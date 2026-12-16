<?php
/**
 * ページ開始 (head + ナビ + フラッシュ + <main>)
 * @var string|null $title   ページタイトル
 * @var string      $active  現在のページ (home|blog|auth)
 * @var bool        $bare    true ならナビを表示しない (管理者ログイン等)
 */
$S = site();
$siteTitle = $S['settings']['site_title'] ?? 'Portfolio';
$fullTitle = isset($title) ? "$title | $siteTitle" : $siteTitle;
$desc = $S['settings']['meta_description'] ?? '';
?><!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($fullTitle) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta property="og:title" content="<?= e($fullTitle) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:type" content="website">
<meta name="csrf" content="<?= csrf_token() ?>">
<meta name="color-scheme" content="light dark">
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='8' fill='%230a0e17'/><text x='16' y='22' font-family='monospace' font-size='16' font-weight='700' fill='%2338bdf8' text-anchor='middle'>&lt;/&gt;</text></svg>">
<?php component('layout/theme-script'); ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;700&family=Noto+Sans+JP:wght@400;500;700&display=swap">
<link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>">
<script type="module" src="<?= asset('assets/js/main.js') ?>"></script>
</head>
<body class="min-h-screen">
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2">本文へスキップ</a>
<?php if (empty($bare)) component('layout/navbar', ['active' => $active ?? 'home']); ?>
<?php component('layout/flash'); ?>
<main id="main">
