<?php
/**
 * トップページ
 * セクションの表示順・表示/非表示は 管理画面 → サイト設定 で変更できます。
 * 各セクションの中身は components/sections/*.php を編集してください。
 */
require __DIR__ . '/includes/bootstrap.php';

component('layout/page-start', ['active' => 'home']);

$num = 0;
foreach (enabled_sections() as $key) {
    component("sections/$key", ['num' => $key === 'hero' ? null : ++$num]);
}

component('layout/page-end');
