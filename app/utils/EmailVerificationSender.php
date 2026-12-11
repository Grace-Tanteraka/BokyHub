<?php

declare(strict_types=1);

namespace app\utils;

use RuntimeException;

class EmailVerificationSender
{
    public static function send(string $email, string $token): void
    {
        $directory = dirname(__DIR__) . '/log';
        if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
            throw new RuntimeException('Impossible de créer le répertoire des liens de vérification.');
        }

        $line = json_encode([
            'date_utc' => gmdate(DATE_ATOM),
            'destinataire' => $email,
            'lien' => '/email/verifier?token=' . $token,
        ], JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . PHP_EOL;
        $file = $directory . '/email-verification.log';

        if (file_put_contents($file, $line, FILE_APPEND | LOCK_EX) === false || !chmod($file, 0600)) {
            throw new RuntimeException('Impossible d’écrire le lien de vérification dans le journal privé.');
        }
    }
}
