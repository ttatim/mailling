<?php
declare(strict_types=1);
namespace App\Services;

final class PlatformMailer
{
    public function __construct(private array $config) {}

    public function send(string $to, string $subject, string $html): void
    {
        $from = $this->config['platform_smtp']['from_email'] ?? $this->config['app']['name'] . '@localhost';
        (new PhpMailerService($this->config))->send(
            $to,
            $subject,
            $html,
            strip_tags($html),
            $from,
            $this->config['app']['name'] ?? 'Mail360'
        );
    }
}
