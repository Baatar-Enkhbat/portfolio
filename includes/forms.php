<?php
/** 認証フォーム用の小さなヘルパー */
declare(strict_types=1);

/** next パラメータ: 同一サイト内の .php のみ許可 (オープンリダイレクト対策) */
function safe_next(?string $next): string
{
    $next = (string)$next;
    return preg_match('#^[a-z0-9_\-/]+\.php(\?[\w=&%.\-]*)?(\#[\w-]*)?$#i', $next) && !str_contains($next, '//') ? $next : '';
}

/** 書き込みできない環境なら、原因が分かるエラーを返す */
function storage_error(): ?string
{
    return data_writable() ? null : 'サーバーの data フォルダに書き込めません。FTP で data フォルダの権限を 755 (だめなら 775) にしてください。';
}

function input_field(string $name, string $label, string $type = 'text', string $value = '', array $attrs = []): string
{
    $a = '';
    foreach ($attrs as $k => $v) $a .= $v === true ? " $k" : " $k=\"" . e($v) . '"';
    return '<div><label class="label" for="' . $name . '">' . e($label) . '</label><input id="' . $name . '" class="input" type="' . $type . '" name="' . $name . '" value="' . e($value) . '"' . $a . '></div>';
}
