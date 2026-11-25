<?php
declare(strict_types=1);
namespace App\Config;

use PDO;

final class Database
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo instanceof PDO) return self::$pdo;
        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            self::env('DB_HOST', '127.0.0.1'),
            self::env('DB_PORT', '3306'),
            self::env('DB_NAME', 'sports_day'));
        return self::$pdo = new PDO($dsn, self::env('DB_USER', 'root'), self::env('DB_PASS', ''), [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }

    /**
     * Setting lookup: real environment variable first, then an optional `.env` file in the
     * project root (copy .env.example to .env), then the default. XAMPP needs no setup at all
     * (root, empty password, database "sports_day").
     */
    private static function env(string $key, string $default): string
    {
        static $file = null;
        if ($file === null) {
            $file = [];
            $path = dirname(__DIR__, 2) . '/.env';
            if (is_readable($path)) {
                foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
                    $line = trim($line);
                    if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) continue;
                    [$k, $v] = explode('=', $line, 2);
                    $file[trim($k)] = trim($v, " \t\"'");
                }
            }
        }
        $env = getenv($key);
        if ($env !== false && $env !== '') return $env;
        return $file[$key] ?? $default;
    }
}
