<?php /** セッションのフラッシュメッセージ (3.5秒で自動で消える) */
if (!$f = flash()) return; ?>
<div data-toast role="status" class="fixed top-20 left-1/2 z-[60] -translate-x-1/2 rounded-xl px-5 py-3 text-sm font-medium text-white shadow-lg <?= $f['type'] === 'err' ? 'bg-rose-600' : 'bg-emerald-600' ?>"><?= e($f['msg']) ?></div>
