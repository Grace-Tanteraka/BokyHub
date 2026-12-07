<?php

namespace app\utils;

/**
 * Messages flash : affichés une seule fois, puis supprimés de la session (besoin 10).
 */
class Flash
{
    public static function set(string $type, string $message): void
    {
        $_SESSION['flash'][] = ['type' => $type, 'message' => $message]; // succes | erreur | info
    }

    public static function consume(): array
    {
        $messages = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $messages;
    }
}