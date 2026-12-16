<?php
require __DIR__ . '/includes/bootstrap.php';
$t = (string)($_GET['t'] ?? '');
$subs = json_read('subscribers', []);
$before = count($subs);
if ($t !== '') $subs = array_values(array_filter($subs, fn($s) => !hash_equals($s['token'] ?? '', $t)));
if (count($subs) !== $before) {
    try { json_write('subscribers', $subs); flash('配信を停止しました'); }
    catch (RuntimeException $ex) { flash($ex->getMessage(), 'err'); }
}
else flash('リンクが無効です', 'err');
redirect('index.php');
