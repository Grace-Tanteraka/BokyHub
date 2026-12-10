<?php

namespace app\utils;

/**
 * Jeton anti-CSRF : empêche un autre site de soumettre un formulaire à la place de l'utilisateur.
 */
class Csrf
{
    private const DUREE_JETON_SOUMISSION = 1800;

    public static function token(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    public static function submissionToken(): string
    {
        $now = time();
        $tokens = $_SESSION['submission_tokens'] ?? [];
        if (!is_array($tokens)) {
            $tokens = [];
        }

        foreach ($tokens as $token => $expiration) {
            if (!is_int($expiration) || $expiration <= $now) {
                unset($tokens[$token]);
            }
        }

        $token = bin2hex(random_bytes(32));
        $tokens[$token] = $now + self::DUREE_JETON_SOUMISSION;
        $_SESSION['submission_tokens'] = $tokens;

        return $token;
    }

    public static function consumeSubmissionToken(?string $token): bool
    {
        if (!is_string($token) || !preg_match('/\A[a-f0-9]{64}\z/', $token)) {
            return false;
        }

        $expiration = $_SESSION['submission_tokens'][$token] ?? null;
        if (!is_int($expiration) || $expiration <= time()) {
            return false;
        }

        unset($_SESSION['submission_tokens'][$token]);

        return true;
    }

    public static function verify(?string $token): bool
    {
        return is_string($token)
            && !empty($_SESSION['csrf'])
            && hash_equals($_SESSION['csrf'], $token);
    }
}