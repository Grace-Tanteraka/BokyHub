<?php

declare(strict_types=1);

namespace app\utils;

class I18n
{
    private const DEFAULT_LOCALE = 'fr';
    private const SUPPORTED_LOCALES = ['fr', 'en'];

    /** @var array<string, string>|null */
    private static ?array $english = null;

    public static function locale(): string
    {
        $locale = $_SESSION['user']['langue'] ?? self::DEFAULT_LOCALE;

        return is_string($locale) && in_array($locale, self::SUPPORTED_LOCALES, true)
            ? $locale
            : self::DEFAULT_LOCALE;
    }

    public static function t(string $french): string
    {
        if (self::locale() === self::DEFAULT_LOCALE) {
            return $french;
        }

        self::$english ??= require dirname(__DIR__) . '/lang/en.php';

        return self::$english[$french] ?? $french;
    }
}
