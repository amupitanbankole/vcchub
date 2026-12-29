<?php
declare(strict_types=1);

namespace VCCHub\Services;

final class Mailer
{
    public static function send(string $to, string $subject, string $html): bool
    {
        $from = getenv('MAIL_FROM') ?: 'no-reply@vcchub.local';
        $transport = strtolower(getenv('MAIL_TRANSPORT') ?: 'log');

        if ($transport === 'php' && filter_var($from, FILTER_VALIDATE_EMAIL)) {
            $headers = "MIME-Version: 1.0\r\n";
            $headers .= "Content-type: text/html; charset=UTF-8\r\n";
            $headers .= "From: VCCHub <{$from}>\r\n";
            return mail($to, $subject, $html, $headers);
        }

        if ((getenv('APP_ENV') ?: 'local') !== 'local') {
            return false;
        }

        $directory = dirname(__DIR__, 2) . '/storage/logs';
        if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
            return false;
        }
        $entry = '[' . date('c') . "] TO: {$to}\nSUBJECT: {$subject}\n" .
            strip_tags(str_replace(['</p>', '<br>', '<br/>', '<br />'], "\n", $html)) . "\n---\n";
        return file_put_contents($directory . '/mail.log', $entry, FILE_APPEND | LOCK_EX) !== false;
    }
}
