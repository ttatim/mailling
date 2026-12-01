<?php

declare(strict_types=1);

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

final class PhpMailerService
{
    public function __construct(private array $config) {}

    /**
     * Envia e-mail usando PHPMailer com SMTP da plataforma (ou mail() como fallback).
     * O From é o e-mail do usuário; o transporte é da plataforma.
     */
    public function send(
        string $to,
        string $subject,
        string $html,
        string $text,
        string $fromEmail,
        string $fromName = '',
        string $replyTo = '',
        array $inlineImages = []
    ): void {
        require_once dirname(__DIR__, 2) . '/lib/PHPMailer/Exception.php';
        require_once dirname(__DIR__, 2) . '/lib/PHPMailer/PHPMailer.php';
        require_once dirname(__DIR__, 2) . '/lib/PHPMailer/SMTP.php';

        $mail = new PHPMailer(true);

        try {
            $smtp = $this->config['platform_smtp'] ?? null;

            if ($smtp && !empty($smtp['host'])) {
                $mail->isSMTP();
                $mail->Host = $smtp['host'];
                $mail->Port = (int)($smtp['port'] ?? 587);
                $mail->SMTPAuth = !empty($smtp['username']);
                if ($mail->SMTPAuth) {
                    $mail->Username = $smtp['username'];
                    $mail->Password = $smtp['password'] ?? '';
                }
                $security = strtolower($smtp['security'] ?? 'tls');
                if ($security === 'ssl') {
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                } elseif ($security === 'tls') {
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                } else {
                    $mail->SMTPSecure = '';
                    $mail->SMTPAutoTLS = false;
                }
            } else {
                $mail->isMail();
            }

            $mail->CharSet = 'UTF-8';
            $mail->setFrom($fromEmail, $fromName ?: $fromEmail);
            if ($replyTo) {
                $mail->addReplyTo($replyTo);
            }
            $mail->addAddress($to);
            $mail->Subject = $subject;
            $mail->isHTML(true);
            $mail->Body = $html;
            $mail->AltBody = $text;

            foreach ($inlineImages as $img) {
                if (!empty($img['path']) && is_file($img['path'])) {
                    $mail->addEmbeddedImage(
                        $img['path'],
                        $img['cid'] ?? basename($img['path']),
                        basename($img['path']),
                        'base64',
                        $img['mime'] ?? 'image/jpeg'
                    );
                }
            }

            $mail->send();
        } catch (Exception $e) {
            throw new \RuntimeException('Falha no envio: ' . $mail->ErrorInfo);
        }
    }
}
