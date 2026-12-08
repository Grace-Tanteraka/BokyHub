<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use RuntimeException;

final class Database
{
    private static ?PDO $instance = null;

    private function __construct()
    {
    }

    private function __clone()
    {
    }

    public function __wakeup(): void
    {
        throw new RuntimeException('Cannot unserialize a singleton.');
    }

    public static function getInstance(array $dbConfig): PDO
    {
        if (self::$instance instanceof PDO) {
            return self::$instance;
        }

        $driver = $dbConfig['driver'] ?? 'sqlite';

        if ($driver === 'sqlite') {
            $rawPath = (string) ($dbConfig['path'] ?? 'app/database/bokyhub.db');
            $rootDir = dirname(__DIR__, 2);

            $isAbsolute = $rawPath === ':memory:'
                || str_starts_with($rawPath, '/')
                || (bool) preg_match('/^[A-Za-z]:[\\\\\/]/', $rawPath);

            $fullPath = $isAbsolute
                ? $rawPath
                : $rootDir . DIRECTORY_SEPARATOR . ltrim($rawPath, '/\\');

            if ($fullPath !== ':memory:') {
                $dir = dirname($fullPath);
                if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
                    throw new RuntimeException('Unable to create SQLite directory: ' . $dir);
                }
            }

            $dsn = 'sqlite:' . $fullPath;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                $pdo = new PDO($dsn, null, null, $options);
                // SQLite désactive les clés étrangères par défaut : activation explicite
                $pdo->exec('PRAGMA foreign_keys = ON;');
                self::$instance = $pdo;
            } catch (PDOException $e) {
                error_log('SQLite PDO connection error: ' . $e->getMessage());
                throw new RuntimeException('SQLite database connection failed.', 0, $e);
            }

            return self::$instance;
        }

        throw new RuntimeException('Unsupported database driver: ' . $driver);
    }
}