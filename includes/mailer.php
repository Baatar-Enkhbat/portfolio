<?php
/** PHPMailer ラッパー — 設定は管理画面「メール設定」(data/mail.json) */
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailException;

require_once ROOT . '/lib/PHPMailer/Exception.php';
require_once ROOT . '/lib/PHPMailer/PHPMailer.php';
require_once ROOT . '/lib/PHPMailer/SMTP.php';

function mail_config(): array
{
    return array_merge([
        'host' => '', 'port' => 587, 'user' => '', 'pass' => '', 'secure' => 'tls',
        'from_email' => '', 'from_name' => 'Portfolio', 'to_email' => '', 'autoreply' => true,
    ], json_read('mail', []));
}

/**
 * メール送信。成功で true、失敗時は $err にエラーメッセージ。
 * host が空なら PHP の mail() (共有サーバーの sendmail) を使用。
 */
function send_mail(string $to, string $subject, string $html, ?string $replyTo = null, ?string &$err = null): bool
{
    $c = mail_config();
    $m = new PHPMailer(true);
    try {
        $m->CharSet = 'UTF-8';
        $m->Encoding = 'base64';
        if ($c['host'] !== '') {
            $m->isSMTP();
            $m->Host = $c['host'];
            $m->Port = (int)$c['port'];
            $m->SMTPAuth = $c['user'] !== '';
            $m->Username = $c['user'];
            $m->Password = $c['pass'];
            if ($c['secure'] === 'ssl') $m->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            elseif ($c['secure'] === 'tls') $m->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            else { $m->SMTPSecure = ''; $m->SMTPAutoTLS = false; }
            $m->Timeout = 15;
        } else {
            $m->isMail();
        }
        $from = $c['from_email'] ?: ($c['user'] ?: 'no-reply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost'));
        $m->setFrom($from, $c['from_name']);
        $m->addAddress($to);
        if ($replyTo) $m->addReplyTo($replyTo);
        $m->isHTML(true);
        $m->Subject = $subject;
        $m->Body = '<div style="font-family:sans-serif;line-height:1.7;color:#1e293b">' . $html . '</div>';
        $m->AltBody = trim(html_entity_decode(strip_tags(str_replace(['<br>', '</p>'], "\n", $html))));
        $m->send();
        return true;
    } catch (MailException $ex) {
        $err = $m->ErrorInfo ?: $ex->getMessage();
        error_log('[mail] ' . $err);
        return false;
    }
}
